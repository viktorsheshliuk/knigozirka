<?php
// Heading
$_['heading_title'] = 'Підписка на зміну ціни';
$_['heading_unsubscribe'] = 'Відписка від сповіщень';

// Text
$_['text_success_send'] = 'Ви успішно підписались на сповіщення про зміну ціни! Ми повідомимо вас, коли ціна зміниться.';
$_['text_success_remove'] = 'Запит на відстеження ціни успішно видалено!';
$_['text_unsubscribe_success'] = 'Ви успішно відписались від сповіщень про зміну ціни товару "%s".';
$_['text_enter_info'] = 'Введіть свої контактні дані для отримання сповіщення про зміну ціни';
$_['text_terms'] = 'Я погоджуюсь з <a href="%s"><u>%s</u></a>';
$_['text_account'] = 'Особистий кабінет';
$_['text_pagination'] = 'Показано з %d по %d з %d (%d сторінок)';
$_['text_no_requests'] = 'У вас немає активних запитів на відстеження цін';
$_['text_confirm_remove'] = 'Ви впевнені, що хочете видалити цей запит?';
$_['default_sms_template_customer'] = 'Привіт, [customer_name]! Ціна товару "[product_name]" змінилась: Була: [old_price] Стала: [new_price] Перейти до товару: [product_url]';

// Entry
$_['enter_customer_name'] = 'Ваше ім\'я';
$_['enter_phone'] = 'Номер телефону';
$_['enter_email'] = 'Email адреса';

// Buttons
$_['button_subscribe'] = 'Підписатися';
$_['button_continue'] = 'Продовжити покупки';
$_['button_close'] = 'Закрити';

// Columns (для особистого кабінету)
$_['column_product'] = 'Товар';
$_['column_current_price'] = 'Поточна ціна';
$_['column_date_created'] = 'Дата підписки';
$_['column_status'] = 'Статус';
$_['column_action'] = 'Дії';

// Status
$_['text_status_pending'] = 'Очікує';
$_['text_status_sent'] = 'Відправлено';

// Mail templates (дефолтні)
$_['mail_subject'] = 'Зміна ціни товару - %s';
$_['mail_welcome'] = 'Вітаємо, %s!';
$_['mail_body'] = 'Привіт, %s!<br><br>Ціна товару "%s" змінилась:<br><br>Була: %s<br>Стала: %s<br><br>Перейти до товару: <a href="%s">Переглянути товар</a>';

// Errors
$_['error_customer_name'] = 'Ім\'я має бути від 1 до 32 символів!';
$_['error_phone'] = 'Номер телефону має бути від 3 до 15 символів!';
$_['error_phone_mask'] = 'Номер телефону не відповідає заданому формату!';
$_['error_email'] = 'Невірний формат email адреси!';
$_['error_agree'] = 'Ви повинні погодитись з %s!';
$_['error_already_subscribed'] = 'Ви вже підписані на зміну ціни цього товару!';
$_['error_remove'] = 'Помилка при видаленні запиту!';
$_['error_invalid_token'] = 'Невірний токен для відписки!';
$_['error_token_required'] = 'Не вказано токен для відписки!';