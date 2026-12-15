<?php
class ModelExtensionPaymentWayforpay extends Model {
	public function getAttempts($order_id) {
		$query = $this->db->query("SELECT order_reference, amount, status, date_added, date_modified FROM `" . DB_PREFIX . "wayforpay_payment` WHERE order_id = '" . (int)$order_id . "' ORDER BY payment_id DESC");

		return $query->rows;
	}
}
