<?php
// Heading
$_['heading_title'] = 'Price Change Subscription';
$_['heading_unsubscribe'] = 'Unsubscribe from Notifications';

// Text
$_['text_success_send'] = 'You have successfully subscribed to price change notifications! We will notify you when the price changes.';
$_['text_success_remove'] = 'Price tracking request successfully removed!';
$_['text_unsubscribe_success'] = 'You have successfully unsubscribed from price change notifications for the product "%s".';
$_['text_enter_info'] = 'Enter your contact details to receive price change notifications';
$_['text_terms'] = 'I agree with <a href="%s"><u>%s</u></a>';
$_['text_account'] = 'My Account';
$_['text_pagination'] = 'Showing %d to %d of %d (%d Pages)';
$_['text_no_requests'] = 'You have no active price tracking requests';
$_['text_confirm_remove'] = 'Are you sure you want to delete this request?';
$_['default_sms_template_customer'] = 'Hello, [customer_name]! The price of the product "[product_name]" has changed: Was: [old_price] Now: [new_price] Go to the product: [product_url]';

// Entry
$_['enter_customer_name'] = 'Your Name';
$_['enter_phone'] = 'Phone Number';
$_['enter_email'] = 'Email Address';

// Buttons
$_['button_subscribe'] = 'Subscribe';
$_['button_continue'] = 'Continue Shopping';
$_['button_close'] = 'Close';

// Columns (for My Account)
$_['column_product'] = 'Product';
$_['column_current_price'] = 'Current Price';
$_['column_date_created'] = 'Subscription Date';
$_['column_status'] = 'Status';
$_['column_action'] = 'Actions';

// Status
$_['text_status_pending'] = 'Pending';
$_['text_status_sent'] = 'Sent';

// Mail templates (default)
$_['mail_subject'] = 'Price Change Notification - %s';
$_['mail_welcome'] = 'Welcome, %s!';
$_['mail_body'] = 'Hello, %s!<br><br>The price of the product "%s" has changed:<br><br>Was: %s<br>Now: %s<br><br>Go to the product: <a href="%s">View Product</a>';

// Errors
$_['error_customer_name'] = 'Name must be between 1 and 32 characters!';
$_['error_phone'] = 'Phone number must be between 3 and 15 characters!';
$_['error_phone_mask'] = 'Phone number does not match the required format!';
$_['error_email'] = 'Invalid email address format!';
$_['error_agree'] = 'You must agree with %s!';
$_['error_already_subscribed'] = 'You are already subscribed to price changes for this product!';
$_['error_remove'] = 'Error removing the request!';
$_['error_invalid_token'] = 'Invalid token for unsubscription!';
$_['error_token_required'] = 'Unsubscription token not provided!';