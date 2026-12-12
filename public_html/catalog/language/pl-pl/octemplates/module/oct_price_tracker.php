<?php
// Heading
$_['heading_title'] = 'Subskrypcja zmiany ceny';
$_['heading_unsubscribe'] = 'Rezygnacja z powiadomień';

// Text
$_['text_success_send'] = 'Pomyślnie zasubskrybowałeś powiadomienia o zmianie ceny! Poinformujemy Cię, gdy cena się zmieni.';
$_['text_success_remove'] = 'Żądanie śledzenia ceny zostało pomyślnie usunięte!';
$_['text_unsubscribe_success'] = 'Pomyślnie zrezygnowałeś z powiadomień o zmianie ceny produktu "%s".';
$_['text_enter_info'] = 'Wprowadź swoje dane kontaktowe, aby otrzymać powiadomienie o zmianie ceny';
$_['text_terms'] = 'Zgadzam się z <a href="%s"><u>%s</u></a>';
$_['text_account'] = 'Moje konto';
$_['text_pagination'] = 'Wyświetlono od %d do %d z %d (%d stron)';
$_['text_no_requests'] = 'Nie masz aktywnych żądań śledzenia cen';
$_['text_confirm_remove'] = 'Czy na pewno chcesz usunąć to żądanie?';
$_['default_sms_template_customer'] = 'Cześć, [customer_name]! Cena produktu "[product_name]" zmieniła się: Była: [old_price] Stała: [new_price] Przejdź do produktu: [product_url]';

// Entry
$_['enter_customer_name'] = 'Twoje imię';
$_['enter_phone'] = 'Numer telefonu';
$_['enter_email'] = 'Adres e-mail';

// Buttons
$_['button_subscribe'] = 'Subskrybuj';
$_['button_continue'] = 'Kontynuuj zakupy';
$_['button_close'] = 'Zamknij';

// Columns (dla mojego konta)
$_['column_product'] = 'Produkt';
$_['column_current_price'] = 'Aktualna cena';
$_['column_date_created'] = 'Data subskrypcji';
$_['column_status'] = 'Status';
$_['column_action'] = 'Akcje';

// Status
$_['text_status_pending'] = 'Oczekujące';
$_['text_status_sent'] = 'Wysłano';

// Mail templates (domyślne)
$_['mail_subject'] = 'Zmiana ceny produktu - %s';
$_['mail_welcome'] = 'Witaj, %s!';
$_['mail_body'] = 'Witaj, %s!<br><br>Cena produktu "%s" została zmieniona:<br><br>Było: %s<br>Jest: %s<br><br>Przejdź do produktu: <a href="%s">Zobacz produkt</a>';

// Errors
$_['error_customer_name'] = 'Imię musi mieć od 1 do 32 znaków!';
$_['error_phone'] = 'Numer telefonu musi mieć od 3 do 15 znaków!';
$_['error_phone_mask'] = 'Numer telefonu nie pasuje do wymaganego formatu!';
$_['error_email'] = 'Nieprawidłowy format adresu e-mail!';
$_['error_agree'] = 'Musisz zgodzić się z %s!';
$_['error_already_subscribed'] = 'Jesteś już zapisany na zmianę ceny tego produktu!';
$_['error_remove'] = 'Błąd podczas usuwania żądania!';
$_['error_invalid_token'] = 'Nieprawidłowy token do rezygnacji!';
$_['error_token_required'] = 'Nie podano tokenu do rezygnacji!';