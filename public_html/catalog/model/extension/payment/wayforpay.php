<?php
class ModelExtensionPaymentWayforpay extends Model {

	public function getMethod($address, $total) {
		$this->load->language('extension/payment/wayforpay');

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "zone_to_geo_zone WHERE geo_zone_id = '" . (int)$this->config->get('payment_wayforpay_geo_zone_id') . "' AND country_id = '" . (int)$address['country_id'] . "' AND (zone_id = '" . (int)$address['zone_id'] . "' OR zone_id = '0')");

		if ($this->config->get('payment_wayforpay_total') > 0 && $this->config->get('payment_wayforpay_total') > $total) {
			$status = false;
		} elseif (!$this->config->get('payment_wayforpay_geo_zone_id')) {
			$status = true;
		} elseif ($query->num_rows) {
			$status = true;
		} else {
			$status = false;
		}

		$method_data = array();

		if ($status) {
			$method_data = array(
				'code'       => 'wayforpay',
				'title'      => $this->language->get('text_title'),
				'terms'      => '',
				'sort_order' => $this->config->get('payment_wayforpay_sort_order')
			);
		}

		return $method_data;
	}

	/**
	 * Подпись публичной ссылки на оплату (ссылка без входа в аккаунт, без перебора заказов).
	 * Та же формула используется в админке (admin/controller/extension/payment/wayforpay.php).
	 */
	public function getHash($order_id) {
		return hash_hmac('sha256', (string)(int)$order_id, (string)$this->config->get('payment_wayforpay_secretkey'));
	}

	public function checkHash($order_id, $hash) {
		return is_string($hash) && hash_equals($this->getHash($order_id), $hash);
	}

	public function getPayUrl($order_id) {
		return $this->url->link('extension/payment/wayforpay/pay', 'order_id=' . (int)$order_id . '&hash=' . $this->getHash($order_id), true);
	}

	public function getPendingStatusId() {
		$id = (int)$this->config->get('payment_wayforpay_pending_status_id');

		return $id ? $id : (int)$this->config->get('config_order_status_id');
	}

	public function getPaidStatusId() {
		return (int)$this->config->get('payment_wayforpay_order_status_id');
	}

	/* ---------- Попытки оплаты (oc_wayforpay_payment) ---------- */

	public function addAttempt($order_id, $reference, $amount) {
		$this->db->query("INSERT IGNORE INTO `" . DB_PREFIX . "wayforpay_payment` SET order_id = '" . (int)$order_id . "', order_reference = '" . $this->db->escape($reference) . "', amount = '" . (float)$amount . "', status = '', date_added = NOW(), date_modified = NOW()");
	}

	/**
	 * Записывает статус попытки. Для Approved возвращает true только если статус
	 * переведён в Approved впервые (защита от повторной обработки одного и того же callback).
	 */
	public function setAttemptStatus($order_id, $reference, $amount, $status) {
		$this->addAttempt($order_id, $reference, $amount);

		$this->db->query("UPDATE `" . DB_PREFIX . "wayforpay_payment` SET status = '" . $this->db->escape($status) . "', date_modified = NOW() WHERE order_reference = '" . $this->db->escape($reference) . "' AND status <> 'Approved'");

		return $status == 'Approved' && $this->db->countAffected() > 0;
	}

	public function hasApprovedAttempt($order_id) {
		$query = $this->db->query("SELECT payment_id FROM `" . DB_PREFIX . "wayforpay_payment` WHERE order_id = '" . (int)$order_id . "' AND status = 'Approved' LIMIT 1");

		return (bool)$query->num_rows;
	}

	/**
	 * Попытки, по которым ещё нет итогового результата (мог запоздать callback), за последние сутки.
	 */
	public function getUnresolvedAttempts($order_id) {
		$query = $this->db->query("SELECT order_reference FROM `" . DB_PREFIX . "wayforpay_payment` WHERE order_id = '" . (int)$order_id . "' AND status NOT IN ('Approved', 'Declined', 'Expired', 'Refunded', 'Voided') AND date_added > DATE_SUB(NOW(), INTERVAL 1 DAY) ORDER BY payment_id DESC LIMIT 5");

		return array_column($query->rows, 'order_reference');
	}

	/* ---------- Лог (storage/logs/wayforpay.log) ---------- */

	public function log($event, $order_id = 0, $data = null) {
		$ip = isset($this->request->server['REMOTE_ADDR']) ? $this->request->server['REMOTE_ADDR'] : '-';

		$line = '[' . $ip . '] ' . $event . ($order_id ? ' order_id=' . (int)$order_id : '');

		if ($data !== null) {
			$line .= ' ' . (is_string($data) ? $data : json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
		}

		$log = new Log('wayforpay.log');
		$log->write($line);
	}
}
