<?php
// Heading
$_['heading_title'] = 'Подписка на изменение цены';
$_['heading_unsubscribe'] = 'Отписка от уведомлений';

// Text
$_['text_success_send'] = 'Вы успешно подписались на уведомления об изменении цены! Мы сообщим вам, когда цена изменится.';
$_['text_success_remove'] = 'Запрос на отслеживание цены успешно удален!';
$_['text_unsubscribe_success'] = 'Вы успешно отписались от уведомлений об изменении цены товара "%s".';
$_['text_enter_info'] = 'Введите свои контактные данные для получения уведомления об изменении цены';
$_['text_terms'] = 'Я согласен с <a href="%s"><u>%s</u></a>';
$_['text_account'] = 'Личный кабинет';
$_['text_pagination'] = 'Показано с %d по %d из %d (%d страниц)';
$_['text_no_requests'] = 'У вас нет активных запросов на отслеживание цен';
$_['text_confirm_remove'] = 'Вы уверены, что хотите удалить этот запрос?';
$_['default_sms_template_customer'] = 'Привет, [customer_name]! Цена товара "[product_name]" изменилась: Была: [old_price] Стала: [new_price] Перейти к товару: [product_url]';

// Entry
$_['enter_customer_name'] = 'Ваше имя';
$_['enter_phone'] = 'Номер телефона';
$_['enter_email'] = 'Email адрес';

// Buttons
$_['button_subscribe'] = 'Подписаться';
$_['button_continue'] = 'Продолжить покупки';
$_['button_close'] = 'Закрыть';

// Columns (для личного кабинета)
$_['column_product'] = 'Товар';
$_['column_current_price'] = 'Текущая цена';
$_['column_date_created'] = 'Дата подписки';
$_['column_status'] = 'Статус';
$_['column_action'] = 'Действия';

// Status
$_['text_status_pending'] = 'Ожидает';
$_['text_status_sent'] = 'Отправлено';

// Mail templates (дефолтные)
$_['mail_subject'] = 'Изменение цены товара - %s';
$_['mail_welcome'] = 'Добро пожаловать, %s!';
$_['mail_body'] = 'Здравствуйте, %s!<br><br>Цена товара "%s" изменилась:<br><br>Была: %s<br>Стала: %s<br><br>Перейти к товару: <a href="%s">Посмотреть товар</a>';

// Errors
$_['error_customer_name'] = 'Имя должно быть от 1 до 32 символов!';
$_['error_phone'] = 'Номер телефона должен быть от 3 до 15 символов!';
$_['error_phone_mask'] = 'Номер телефона не соответствует заданному формату!';
$_['error_email'] = 'Неверный формат email адреса!';
$_['error_agree'] = 'Вы должны согласиться с %s!';
$_['error_already_subscribed'] = 'Вы уже подписаны на изменение цены этого товара!';
$_['error_remove'] = 'Ошибка при удалении запроса!';
$_['error_invalid_token'] = 'Неверный токен для отписки!';
$_['error_token_required'] = 'Не указан токен для отписки!';