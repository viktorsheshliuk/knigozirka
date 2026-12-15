<?php

class ControllerExtensionPaymentWayforpay extends Controller
{
    const API_URL = 'https://api.wayforpay.com/api';

    public $codesCurrency = array(
            980 => 'UAH',
            840 => 'USD',
            978 => 'EUR',
            643 => 'RUB',
        );

    /**
     * Вывод в чекауте: ссылка, по которой заказ подтверждается (создаётся запись в админке),
     * после чего покупатель попадает на страницу успеха с кнопкой «Оплатити замовлення».
     * Смарт-чекаут сам переходит по первой <a href> из этого вывода.
     */
    public function index()
    {
        $this->language->load('extension/payment/wayforpay');

        $data['action'] = $this->url->link('extension/payment/wayforpay/confirm', '', true);
        $data['button_confirm'] = $this->language->get('button_wayforpay_confirm');

        return $this->load->view('extension/payment/wayforpay', $data);
    }

    /**
     * Подтверждение заказа без оплаты: статус «Очікуємо оплату», письмо со ссылкой, редирект на success.
     */
    public function confirm()
    {
        $this->load->model('checkout/order');
        $this->load->model('extension/payment/wayforpay');

        $order_id = isset($this->session->data['order_id']) ? (int)$this->session->data['order_id'] : 0;

        $payment_method = isset($this->session->data['payment_method']) ? $this->session->data['payment_method'] : '';
        $payment_code = is_array($payment_method) ? (isset($payment_method['code']) ? $payment_method['code'] : '') : $payment_method;

        if (!$order_id || $payment_code != 'wayforpay') {
            $this->model_extension_payment_wayforpay->log('CONFIRM_SKIPPED', $order_id, 'no session order or payment method is not wayforpay');
            $this->response->redirect($this->url->link('checkout/checkout', '', true));
        }

        $order_info = $this->model_checkout_order->getOrder($order_id);

        if (!$order_info) {
            $this->response->redirect($this->url->link('checkout/checkout', '', true));
        }

        if ($order_info['order_status_id'] == 0) {
            $pending_status_id = $this->model_extension_payment_wayforpay->getPendingStatusId();

            $this->model_checkout_order->addOrderHistory($order_id, $pending_status_id, 'WayForPay: очікуємо оплату', false);

            $mail_sent = $this->sendPayLinkMail($order_info);

            $this->model_extension_payment_wayforpay->log('CONFIRM', $order_id, array('status_id' => $pending_status_id, 'email' => $order_info['email'], 'mail_sent' => $mail_sent, 'pay_url' => $this->model_extension_payment_wayforpay->getPayUrl($order_id)));
        }

        $this->response->redirect($this->url->link('checkout/success', '', true));
    }

    /**
     * Публичная ссылка на оплату: /index.php?route=extension/payment/wayforpay/pay&order_id=N&hash=...
     */
    public function pay()
    {
        $this->language->load('extension/payment/wayforpay');
        $this->load->model('checkout/order');
        $this->load->model('extension/payment/wayforpay');

        $order_id = isset($this->request->get['order_id']) ? (int)$this->request->get['order_id'] : 0;
        $hash = isset($this->request->get['hash']) ? $this->request->get['hash'] : '';

        if (!$order_id || !$this->model_extension_payment_wayforpay->checkHash($order_id, $hash)) {
            $this->model_extension_payment_wayforpay->log('PAY_BLOCKED', $order_id, 'invalid hash');
            $this->showMessage($this->language->get('text_wayforpay_unavailable'), 404);
            return;
        }

        $order_info = $this->model_checkout_order->getOrder($order_id);

        if (!$order_info || $order_info['payment_code'] != 'wayforpay') {
            $this->model_extension_payment_wayforpay->log('PAY_BLOCKED', $order_id, 'order not found or not wayforpay');
            $this->showMessage($this->language->get('text_wayforpay_unavailable'), 404);
            return;
        }

        $paid_status_id = $this->model_extension_payment_wayforpay->getPaidStatusId();

        // Защита от двойной оплаты, уровень 1: уже оплачен
        if ($order_info['order_status_id'] == $paid_status_id || $this->model_extension_payment_wayforpay->hasApprovedAttempt($order_id)) {
            $this->model_extension_payment_wayforpay->log('PAY_BLOCKED', $order_id, 'already paid');
            $this->showMessage(sprintf($this->language->get('text_wayforpay_already_paid'), $order_id));
            return;
        }

        // Оплата доступна только пока заказ в статусе «Очікуємо оплату»
        if ($order_info['order_status_id'] != $this->model_extension_payment_wayforpay->getPendingStatusId()) {
            $this->model_extension_payment_wayforpay->log('PAY_BLOCKED', $order_id, 'order status ' . $order_info['order_status_id'] . ' is not pending');
            $this->showMessage($this->language->get('text_wayforpay_unavailable'));
            return;
        }

        // Уровень 2: callback по прошлой попытке мог запоздать — спрашиваем статус у WayForPay
        foreach ($this->model_extension_payment_wayforpay->getUnresolvedAttempts($order_id) as $reference) {
            $response = $this->checkStatusApi($reference);

            if ($response && isset($response['transactionStatus'])) {
                if ($response['transactionStatus'] == WayForPay::ORDER_APPROVED) {
                    $this->applyApproved($order_id, $response, 'CHECK_STATUS');
                    $this->showMessage(sprintf($this->language->get('text_wayforpay_already_paid'), $order_id));
                    return;
                }

                $this->model_extension_payment_wayforpay->setAttemptStatus($order_id, $reference, isset($response['amount']) ? $response['amount'] : 0, $response['transactionStatus']);
            }
        }

        $order_info = $this->model_checkout_order->getOrder($order_id);
        $fields = $this->generateFields($order_info);

        $this->model_extension_payment_wayforpay->addAttempt($order_id, $fields['orderReference'], $fields['amount']);
        $this->model_extension_payment_wayforpay->log('PAY_REQUEST', $order_id, $fields);

        $names = $fields['productName'];
        $prices = $fields['productPrice'];
        $counts = $fields['productCount'];
        unset($fields['productName'], $fields['productPrice'], $fields['productCount']);

        $data['action'] = WayForPay::URL;
        $data['fields'] = $fields;
        $data['prod_name'] = $names;
        $data['prod_price'] = $prices;
        $data['prod_count'] = $counts;
        $data['text_redirect'] = $this->language->get('text_wayforpay_redirect');
        $data['button_pay'] = $this->language->get('button_wayforpay_pay');

        $this->response->addHeader('Cache-Control: no-store');
        $this->response->setOutput($this->load->view('extension/payment/wayforpay_redirect', $data));
    }

    public function generateFields($order)
    {
        $w4p = new WayForPay();
        $w4p->setSecretKey($this->config->get('payment_wayforpay_secretkey'));

        $serviceUrl = $this->config->get('payment_wayforpay_serviceUrl');
        $returnUrl = $this->config->get('payment_wayforpay_returnUrl');

        $currency = isset($this->codesCurrency[$order['currency_code']]) ? $this->codesCurrency[$order['currency_code']] : $order['currency_code'];
        $amount = round(($order['total'] * $order['currency_value']), 2);

        $fields = array(
            'orderReference' => $order['order_id'] . WayForPay::ORDER_SEPARATOR . time(),
            'merchantAccount' => $this->config->get('payment_wayforpay_merchant'),
            'orderDate' => strtotime($order['date_added']),
            'merchantAuthType' => 'simpleSignature',
            'merchantDomainName' => $_SERVER['HTTP_HOST'],
            'merchantTransactionSecureType' => 'AUTO',
            'amount' => $amount,
            'currency' => $currency,
            'serviceUrl' => $serviceUrl,
            'returnUrl' => $returnUrl,
            'language' => $this->config->get('payment_wayforpay_language')
        );

        $productNames = array();
        $productQty = array();
        $productPrices = array();
        $this->load->model('account/order');
        $products = $this->model_account_order->getOrderProducts($order['order_id']);
        foreach ($products as $product) {
            $productNames[] = str_replace(array("'", '"', '&#39;', '&'), '', htmlspecialchars_decode($product['name']));
            $productPrices[] = $product['price'];
            $productQty[] = $product['quantity'];
        }

        $fields['productName'] = $productNames;
        $fields['productPrice'] = $productPrices;
        $fields['productCount'] = $productQty;

        /**
         * Check phone
         */
        $phone = str_replace(array('+', ' ', '(', ')'), array('', '', '', ''), $order['telephone']);
        if (strlen($phone) == 10) {
            $phone = '38' . $phone;
        } elseif (strlen($phone) == 11) {
            $phone = '3' . $phone;
        }

        $fields['clientFirstName'] = html_entity_decode($order['payment_firstname'], ENT_QUOTES, 'UTF-8');
        $fields['clientLastName'] = html_entity_decode($order['payment_lastname'], ENT_QUOTES, 'UTF-8');
        $fields['clientEmail'] = $order['email'];
        $fields['clientPhone'] = $phone;
        $fields['clientCity'] = html_entity_decode($order['payment_city'], ENT_QUOTES, 'UTF-8');
        $fields['clientAddress'] = trim(html_entity_decode($order['payment_address_1'] . ' ' . $order['payment_address_2'], ENT_QUOTES, 'UTF-8'));
        $fields['clientCountry'] = $order['payment_iso_code_3'];

        $fields['merchantSignature'] = $w4p->getRequestSignature($fields);

        return $fields;
    }

    /**
     * Возврат покупателя с WayForPay (POST). Статус заказа ставится идемпотентно, как и в callback.
     */
    public function response()
    {
        $this->load->model('extension/payment/wayforpay');

        $data = $_POST;
        $this->model_extension_payment_wayforpay->log('RETURN_IN', 0, $data);

        if (empty($data['orderReference'])) {
            $this->response->redirect($this->url->link('checkout/success', '', true));
        }

        $w4p = $this->getW4p();
        list($order_id,) = explode(WayForPay::ORDER_SEPARATOR, $data['orderReference']);
        $order_id = (int)$order_id;

        if (!$w4p->isSignatureValid($data)) {
            $this->model_extension_payment_wayforpay->log('SIGN_CHECK', $order_id, 'INVALID signature on return');
            $this->session->data['error'] = 'An error has occurred during payment';
            $this->response->redirect($this->url->link('checkout/failure', '', true));
        }

        if ($data['transactionStatus'] == WayForPay::ORDER_APPROVED) {
            $this->applyApproved($order_id, $data, 'RETURN');
        } else {
            $this->model_extension_payment_wayforpay->setAttemptStatus($order_id, $data['orderReference'], isset($data['amount']) ? $data['amount'] : 0, $data['transactionStatus']);
        }

        $this->session->data['last_order_id'] = $order_id;
        $this->response->redirect($this->url->link('checkout/success', '', true));
    }

    /**
     * Server-to-server callback (serviceUrl)
     */
    public function callback()
    {
        $this->load->model('extension/payment/wayforpay');

        $raw = file_get_contents("php://input");
        $this->model_extension_payment_wayforpay->log('CALLBACK_IN', 0, $raw);

        $data = json_decode($raw, true);
        $w4p = $this->getW4p();

        try {
            if (!is_array($data) || empty($data['orderReference']) || !$w4p->isSignatureValid($data)) {
                $this->model_extension_payment_wayforpay->log('SIGN_CHECK', 0, 'INVALID signature or body');
                $this->model_extension_payment_wayforpay->log('CALLBACK_OUT', 0, 'error: invalid signature');
                echo 'An error has occurred during payment';
                exit();
            }

            list($order_id,) = explode(WayForPay::ORDER_SEPARATOR, $data['orderReference']);
            $order_id = (int)$order_id;

            $this->model_extension_payment_wayforpay->log('SIGN_CHECK', $order_id, 'ok, status=' . $data['transactionStatus']);

            if ($data['transactionStatus'] == WayForPay::ORDER_APPROVED) {
                $this->applyApproved($order_id, $data, 'CALLBACK');
            } else {
                $this->model_extension_payment_wayforpay->setAttemptStatus($order_id, $data['orderReference'], isset($data['amount']) ? $data['amount'] : 0, $data['transactionStatus']);
            }

            $answer = $w4p->getAnswerToGateWay($data);
            $this->model_extension_payment_wayforpay->log('CALLBACK_OUT', $order_id, $answer);
            echo $answer;
        } catch (\Throwable $e) {
            $this->model_extension_payment_wayforpay->log('CALLBACK_ERROR', 0, $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
            http_response_code(500);
        }

        exit();
    }

    /**
     * Идемпотентно помечает заказ оплаченным.
     *
     * Атомарно отмечает orderReference как Approved: обрабатывается только первый вызов,
     * повторные (ретраи callback, возврат пользователя) ничего не меняют.
     */
    private function applyApproved($order_id, $data, $source)
    {
        $this->load->model('checkout/order');
        $this->load->model('extension/payment/wayforpay');

        $model = $this->model_extension_payment_wayforpay;

        $order = $this->model_checkout_order->getOrder($order_id);

        if (!$order) {
            $model->log('STATUS_CHANGE', $order_id, $source . ': order not found');
            return false;
        }

        $amount = isset($data['amount']) ? (float)$data['amount'] : 0;
        $expected = round($order['total'] * $order['currency_value'], 2);

        if (isset($data['merchantAccount']) && $data['merchantAccount'] != $this->config->get('payment_wayforpay_merchant')) {
            $model->setAttemptStatus($order_id, $data['orderReference'], $amount, 'MerchantMismatch');
            $model->log('STATUS_CHANGE', $order_id, $source . ': MERCHANT MISMATCH ' . $data['merchantAccount']);
            return false;
        }

        if (abs($amount - $expected) > 0.01) {
            $model->setAttemptStatus($order_id, $data['orderReference'], $amount, 'AmountMismatch');
            $model->log('STATUS_CHANGE', $order_id, $source . ': AMOUNT MISMATCH paid=' . $amount . ' expected=' . $expected);
            $this->model_checkout_order->addOrderHistory($order_id, $order['order_status_id'], 'WayForPay: сума оплати (' . $amount . ') не збігається з сумою замовлення (' . $expected . '), orderReference ' . $data['orderReference'] . '. Замовлення НЕ позначено оплаченим.', false);
            return false;
        }

        $first = $model->setAttemptStatus($order_id, $data['orderReference'], $amount, WayForPay::ORDER_APPROVED);

        if (!$first) {
            // этот orderReference уже обработан (повтор callback от WayForPay / возврат пользователя после callback)
            $model->log('STATUS_CHANGE', $order_id, $source . ': already processed ' . $data['orderReference']);
            return true;
        }

        $paid_status_id = $model->getPaidStatusId();

        if ($order['order_status_id'] == $paid_status_id) {
            // уже оплачено другой попыткой — это повторная оплата
            $model->log('DUPLICATE_PAYMENT', $order_id, $source . ': ' . $data['orderReference']);
            $this->model_checkout_order->addOrderHistory($order_id, $paid_status_id, 'WayForPay: ПОВТОРНА оплата (orderReference ' . $data['orderReference'] . ', сума ' . (isset($data['amount']) ? $data['amount'] : '?') . '). Потрібне повернення коштів.', false);
            return true;
        }

        $this->model_checkout_order->addOrderHistory($order_id, $paid_status_id, 'WayForPay: оплату отримано (orderReference ' . $data['orderReference'] . ', ' . $source . ')', false);
        $model->log('STATUS_CHANGE', $order_id, $source . ': -> status ' . $paid_status_id);

        return true;
    }

    /**
     * Запрос CHECK_STATUS к API WayForPay. Возвращает массив ответа с валидной подписью или null.
     */
    private function checkStatusApi($reference)
    {
        $this->load->model('extension/payment/wayforpay');

        $w4p = $this->getW4p();
        $merchant = $this->config->get('payment_wayforpay_merchant');

        $request = array(
            'transactionType' => 'CHECK_STATUS',
            'merchantAccount' => $merchant,
            'orderReference' => $reference,
            'merchantSignature' => hash_hmac('md5', $merchant . ';' . $reference, $w4p->getSecretKey()),
            'apiVersion' => 1
        );

        $this->model_extension_payment_wayforpay->log('CHECK_STATUS_REQ', 0, array('orderReference' => $reference));

        $ch = curl_init(self::API_URL);
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($request),
            CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_CONNECTTIMEOUT => 4
        ));
        $body = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        $this->model_extension_payment_wayforpay->log('CHECK_STATUS_RESP', 0, $body === false ? 'curl error: ' . $error : $body);

        $response = $body ? json_decode($body, true) : null;

        if (!is_array($response) || !isset($response['transactionStatus']) || !$w4p->isSignatureValid($response)) {
            return null;
        }

        return $response;
    }

    private function getW4p()
    {
        $w4p = new WayForPay();
        $w4p->setSecretKey($this->config->get('payment_wayforpay_secretkey'));

        return $w4p;
    }

    private function sendPayLinkMail($order_info)
    {
        if (empty($order_info['email'])) {
            return false;
        }

        try {
            $this->load->language('extension/payment/wayforpay');

            $store_name = html_entity_decode($order_info['store_name'], ENT_QUOTES, 'UTF-8');
            $pay_url = $this->model_extension_payment_wayforpay->getPayUrl($order_info['order_id']);

            $data['title'] = sprintf($this->language->get('mail_wayforpay_subject'), $order_info['order_id']);
            $data['text_greeting'] = sprintf($this->language->get('mail_wayforpay_greeting'), $order_info['firstname']);
            $data['text_body'] = sprintf($this->language->get('mail_wayforpay_body'), $order_info['order_id']);
            $data['text_hint'] = $this->language->get('mail_wayforpay_hint');
            $data['button_pay'] = $this->language->get('button_wayforpay_pay');
            $data['pay_url'] = $pay_url;
            $data['store_name'] = $store_name;

            $this->load->model('setting/setting');
            $from = $this->model_setting_setting->getSettingValue('config_email', $order_info['store_id']);

            if (!$from) {
                $from = $this->config->get('config_email');
            }

            $mail = new Mail($this->config->get('config_mail_engine'));
            $mail->parameter = $this->config->get('config_mail_parameter');
            $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
            $mail->smtp_username = $this->config->get('config_mail_smtp_username');
            $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
            $mail->smtp_port = $this->config->get('config_mail_smtp_port');
            $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

            $mail->setTo($order_info['email']);
            $mail->setFrom($from);
            $mail->setSender($store_name);
            $mail->setSubject(html_entity_decode($data['title'], ENT_QUOTES, 'UTF-8'));
            $mail->setHtml($this->load->view('extension/payment/wayforpay_mail', $data));
            $mail->send();

            return true;
        } catch (\Throwable $e) {
            $this->model_extension_payment_wayforpay->log('MAIL_ERROR', $order_info['order_id'], $e->getMessage());

            return false;
        }
    }

    /**
     * Страница с сообщением (заказ уже оплачен / оплата недоступна)
     */
    private function showMessage($message, $status = 200)
    {
        $this->document->setTitle($message);
        $this->document->setRobots('noindex,nofollow');

        if ($status == 404) {
            $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
        }

        $data['heading_title'] = $message;
        $data['continue'] = $this->url->link('common/home');
        $data['button_continue'] = $this->language->get('button_wayforpay_home');

        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');

        $this->response->setOutput($this->load->view('extension/payment/wayforpay_message', $data));
    }
}

class WayForPay
{
    const ORDER_APPROVED = 'Approved';
    const ORDER_HOLD_APPROVED = 'WaitingAuthComplete';
    const ORDER_IS_PENDING = 'Pending';

    const ORDER_SEPARATOR = '#';

    const SIGNATURE_SEPARATOR = ';';

    const URL = "https://secure.wayforpay.com/pay";

    protected $secret_key = '';
    protected $keysForResponseSignature = array(
        'merchantAccount',
        'orderReference',
        'amount',
        'currency',
        'authCode',
        'cardPan',
        'transactionStatus',
        'reasonCode'
    );

    /** @var array */
    protected $keysForSignature = array(
        'merchantAccount',
        'merchantDomainName',
        'orderReference',
        'orderDate',
        'amount',
        'currency',
        'productName',
        'productCount',
        'productPrice'
    );


    /**
     * @param $option
     * @param $keys
     * @return string
     */
    public function getSignature($option, $keys)
    {
        $hash = array();
        foreach ($keys as $dataKey) {
            if (!isset($option[$dataKey])) {
                $option[$dataKey] = '';
            }
            if (is_array($option[$dataKey])) {
                foreach ($option[$dataKey] as $v) {
                    $hash[] = $v;
                }
            } else {
                $hash [] = $option[$dataKey];
            }
        }

        $hash = implode(self::SIGNATURE_SEPARATOR, $hash);
        return hash_hmac('md5', $hash, $this->getSecretKey());
    }


    /**
     * @param $options
     * @return string
     */
    public function getRequestSignature($options)
    {
        return $this->getSignature($options, $this->keysForSignature);
    }

    /**
     * @param $options
     * @return string
     */
    public function getResponseSignature($options)
    {
        return $this->getSignature($options, $this->keysForResponseSignature);
    }


    /**
     * @param array $data
     * @return string
     */
    public function getAnswerToGateWay($data)
    {
        $time = time();
        $responseToGateway = array(
            'orderReference' => $data['orderReference'],
            'status' => 'accept',
            'time' => $time
        );
        $sign = array();
        foreach ($responseToGateway as $dataKey => $dataValue) {
            $sign [] = $dataValue;
        }
        $sign = implode(self::SIGNATURE_SEPARATOR, $sign);
        $sign = hash_hmac('md5', $sign, $this->getSecretKey());
        $responseToGateway['signature'] = $sign;

        return json_encode($responseToGateway);
    }

    /**
     * @param $response
     * @return bool|string
     */
    public function isPaymentValid($response)
    {
        if (!$this->isSignatureValid($response)) {
            return isset($response['reason']) ? $response['reason'] : 'An error has occurred during payment ';
        }

        // оплаченным считается только Approved (Pending / WaitingAuthComplete — ещё не деньги)
        return $response['transactionStatus'] == self::ORDER_APPROVED;
    }

    /**
     * @param array $response
     * @return bool
     */
    public function isSignatureValid($response)
    {
        if (!is_array($response) || !isset($response['merchantSignature'])) {
            return false;
        }

        return hash_equals($this->getResponseSignature($response), (string)$response['merchantSignature']);
    }

    public function setSecretKey($key)
    {
        $this->secret_key = $key;
    }

    public function getSecretKey()
    {
        return $this->secret_key;
    }
}
