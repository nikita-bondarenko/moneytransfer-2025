<?php
/**
 * Docker SMTP Fix для WordPress
 * Добавьте этот код в functions.php
 */

// Альтернативный способ отправки email для Docker
function docker_smtp_fix() {
    // Настройка для использования локального sendmail/postfix
    ini_set('SMTP', 'localhost');
    ini_set('smtp_port', 25);
    ini_set('sendmail_from', get_option('admin_email'));
}
add_action('init', 'docker_smtp_fix');

// Принудительно использовать PHP mail() вместо SMTP
add_action('phpmailer_init', function($phpmailer) {
    $phpmailer->isMail(); // Использовать PHP mail() функцию
    $phpmailer->From = get_option('admin_email');
    $phpmailer->FromName = get_bloginfo('name');
});

// Логирование отправки писем для отладки
add_action('wp_mail_failed', function($wp_error) {
    error_log('WP Mail Failed: ' . $wp_error->get_error_message());
});

// Альтернативная функция отправки для формы консультации
function send_consultation_email_fallback($name, $phone, $amount, $message) {
    $to = get_option('admin_email');
    $subject = 'Новая заявка на консультацию с сайта ' . get_bloginfo('name');
    
    $email_body = "
Получена новая заявка на консультацию:

Имя и Фамилия: {$name}
Контакт (TG/WA/телефон): {$phone}
Сумма и валюта: {$amount}
Описание задачи: {$message}

Дата: " . current_time('mysql') . "
IP адрес: " . $_SERVER['REMOTE_ADDR'] . "
";

    $headers = "From: " . get_bloginfo('name') . " <" . get_option('admin_email') . ">\r\n";
    $headers .= "Reply-To: {$name} <{$phone}>\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Попробовать отправить через PHP mail()
    $sent = mail($to, $subject, $email_body, $headers);
    
    // Если не удалось, записать в лог
    if (!$sent) {
        error_log("Failed to send consultation email via mail() function");
        // Можно также записать в файл
        file_put_contents(
            get_template_directory() . '/consultation_requests.log', 
            date('Y-m-d H:i:s') . " - " . $email_body . "\n\n", 
            FILE_APPEND
        );
    }
    
    return $sent;
}
?> 