<?php
// *	@copyright Fedka 2017.
// *	@forum	https://opencartforum.com/profile/707994-fedka/
// *	@license LICENSE.txt

class ModelExtensionTotalWayforpayFee extends Model {
	public function getTotal($total) {
		// в сессии способ оплаты бывает строкой (смарт-чекаут до валидации) или массивом ['code' => ...]
		$payment_method = isset($this->session->data['payment_method']) ? $this->session->data['payment_method'] : '';
		$payment_code = is_array($payment_method) ? (isset($payment_method['code']) ? $payment_method['code'] : '') : $payment_method;

		if ($payment_code == 'wayforpay') {
			$this->load->language('extension/total/wayforpay_fee');
			
			$percents = '';
		
			if ($this->config->get('total_wayforpay_fee_percents') == 1) {
				$wayforpay_fee_fee = ($this->cart->getSubTotal() / 100) * $this->config->get('total_wayforpay_fee_fee');
				$percents = '%';
			} else {
				$wayforpay_fee_fee = $this->config->get('total_wayforpay_fee_fee');
			}
			
			/*
			if ($this->cart->hasShipping() && isset($this->session->data['shipping_method'])) {
				if ($this->config->get('wayforpay_fee_percents') == 1) {
					$delivery_fee = ((float)$this->session->data['shipping_method']['cost'] / 100) * $this->config->get('wayforpay_fee_fee');
					$wayforpay_fee_fee = $wayforpay_fee_fee + $delivery_fee;
				}
			}
			*/
			
			$title = ($this->config->get('total_wayforpay_fee_custom_title')) ? $this->config->get('total_wayforpay_fee_custom_title') : $this->language->get('text_title');
			
			$total['totals'][] = array( 
				'code'       => 'wayforpay_fee',
				'title'      => $title . sprintf($this->language->get('text_wayforpay_fee_amount'), $this->config->get('total_wayforpay_fee_fee') . $percents),
				'value'      => $wayforpay_fee_fee,
				'sort_order' => $this->config->get('total_wayforpay_fee_sort_order')
			);
			
			if ($this->config->get('total_wayforpay_fee_tax_class_id')) {
				$tax_rates = $this->tax->getRates($wayforpay_fee_fee, $this->config->get('total_wayforpay_fee_tax_class_id'));
				
				foreach ($tax_rates as $tax_rate) {
					if (!isset($total['taxes'][$tax_rate['tax_rate_id']])) {
						$total['taxes'][$tax_rate['tax_rate_id']] = $tax_rate['amount'];
					} else {
						$total['taxes'][$tax_rate['tax_rate_id']] += $tax_rate['amount'];
					}
				}
			}
			
			$total['total'] += $wayforpay_fee_fee;

		}
	}
}