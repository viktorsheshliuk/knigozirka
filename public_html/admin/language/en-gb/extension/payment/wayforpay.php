<?php
// Heading
$_['heading_title'] = 'WayForPay';

// Text 
$_['text_payment'] = 'Payment';
$_['text_wayforpay'] = '<a onclick="window.open(\'http://wayforpay.com/\');"><img src="view/image/payment/w4p.png" alt="WayForPay" title="WayForPay" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Settings updated';
$_['text_pay'] = 'WayForPay';
$_['text_card'] = 'Credit Card';
$_['text_all_zones'] = 'All Zones';

// Entry
$_['entry_merchant'] = 'Merchant Account:';
$_['entry_secretkey'] = 'Secret key:';

$_['entry_order_status'] = 'Order status after payment:';
$_['entry_currency'] = 'Currency : ';
$_['entry_returnUrl'] = 'Return Url refference :<br /><span class="help">http://{your_domain}/index.php?route=extension/payment/wayforpay/response</span>';
$_['entry_serviceUrl'] = 'Server back refference :<br /><span class="help">http://{your_domain}/index.php?route=extension/payment/wayforpay/callback</span>';
$_['entry_language'] = 'Payment page language :<br /><span class="help">default : RU </span>';
$_['entry_geo_zone']    = 'Geo Zone';

$_['entry_status'] = 'Status:';
$_['entry_sort_order'] = 'Ordering:';

// Error
$_['error_permission'] = "You haven't permission !";
$_['error_merchant'] = 'Merchant Account is incorrect!';
$_['error_secretkey'] = 'Secret key is empty!';
$_['error_returnUrl'] = 'Required returnUrl!';
$_['error_serviceUrl'] = 'Required serviceUrl!';

// Pending status / order tab
$_['entry_pending_status'] = 'Order status before payment:';
$_['text_order_pay_link'] = 'Payment link for the customer';
$_['text_order_pay_link_help'] = 'Copy and send it to the customer. The link stops working once the order is paid.';
$_['text_order_paid'] = 'Paid';
$_['text_order_pending'] = 'Awaiting payment';
$_['text_order_other'] = 'Order status is not "awaiting payment" - the link may be unavailable';
$_['text_order_attempts'] = 'Payment attempts';
$_['text_order_no_attempts'] = 'No payment attempts yet.';
$_['button_copy'] = 'Copy';
$_['button_open'] = 'Open';
?>