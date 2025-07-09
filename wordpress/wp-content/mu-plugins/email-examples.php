<?php
/**
 * Примеры использования email функций для MoneyTransfer
 * Этот файл содержит готовые функции для отправки различных типов писем
 */

// Предотвращаем прямой доступ к файлу
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Отправка письма подтверждения регистрации
 */
function mt_send_registration_confirmation($user_email, $user_name, $activation_link = '') {
    $subject = 'Подтверждение регистрации на MoneyTransfer';
    
    $message = '
    <html>
    <head>
        <title>Подтверждение регистрации</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #2c5aa0; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; }
            .button { background-color: #2c5aa0; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0; }
            .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>MoneyTransfer</h1>
                <p>Система денежных переводов</p>
            </div>
            <div class="content">
                <h2>Добро пожаловать, ' . esc_html($user_name) . '!</h2>
                <p>Спасибо за регистрацию в системе MoneyTransfer. Для завершения регистрации подтвердите ваш email адрес.</p>
                ' . (!empty($activation_link) ? '<p><a href="' . esc_url($activation_link) . '" class="button">Подтвердить email</a></p>' : '') . '
                <p>Если вы не регистрировались на нашем сайте, просто проигнорируйте это письмо.</p>
            </div>
            <div class="footer">
                <p>&copy; ' . date('Y') . ' MoneyTransfer. Все права защищены.</p>
                <p>Это автоматическое письмо, не отвечайте на него.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: MoneyTransfer <noreply@moneytransfer.su>'
    );
    
    return wp_mail($user_email, $subject, $message, $headers);
}

/**
 * Отправка уведомления о новом переводе
 */
function mt_send_transfer_notification($recipient_email, $recipient_name, $transfer_details) {
    $subject = 'Новый денежный перевод - MoneyTransfer';
    
    $message = '
    <html>
    <head>
        <title>Уведомление о переводе</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #28a745; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; }
            .transfer-info { background-color: white; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .amount { font-size: 24px; font-weight: bold; color: #28a745; text-align: center; margin: 20px 0; }
            .button { background-color: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0; }
            .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>MoneyTransfer</h1>
                <p>У вас новый перевод!</p>
            </div>
            <div class="content">
                <h2>Здравствуйте, ' . esc_html($recipient_name) . '!</h2>
                <p>Вы получили новый денежный перевод через систему MoneyTransfer.</p>
                
                <div class="transfer-info">
                    <h3>Детали перевода:</h3>
                    <p><strong>Сумма:</strong> <span class="amount">' . esc_html($transfer_details['amount']) . ' ' . esc_html($transfer_details['currency']) . '</span></p>
                    <p><strong>От:</strong> ' . esc_html($transfer_details['sender_name']) . '</p>
                    <p><strong>Номер перевода:</strong> ' . esc_html($transfer_details['transfer_id']) . '</p>
                    <p><strong>Дата:</strong> ' . esc_html($transfer_details['date']) . '</p>
                    ' . (!empty($transfer_details['message']) ? '<p><strong>Сообщение:</strong> ' . esc_html($transfer_details['message']) . '</p>' : '') . '
                </div>
                
                ' . (!empty($transfer_details['claim_link']) ? '<p><a href="' . esc_url($transfer_details['claim_link']) . '" class="button">Получить перевод</a></p>' : '') . '
                
                <p><strong>Важно:</strong> Для получения перевода вам может потребоваться предъявить документ, удостоверяющий личность.</p>
            </div>
            <div class="footer">
                <p>&copy; ' . date('Y') . ' MoneyTransfer. Все права защищены.</p>
                <p>Если у вас есть вопросы, свяжитесь с нашей службой поддержки.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: MoneyTransfer <noreply@moneytransfer.su>'
    );
    
    return wp_mail($recipient_email, $subject, $message, $headers);
}

/**
 * Отправка уведомления об изменении статуса перевода
 */
function mt_send_status_update($user_email, $user_name, $transfer_id, $old_status, $new_status, $message = '') {
    $subject = 'Изменение статуса перевода #' . $transfer_id . ' - MoneyTransfer';
    
    $status_colors = array(
        'pending' => '#ffc107',
        'processing' => '#17a2b8',
        'completed' => '#28a745',
        'cancelled' => '#dc3545',
        'failed' => '#dc3545'
    );
    
    $status_names = array(
        'pending' => 'Ожидает обработки',
        'processing' => 'В обработке',
        'completed' => 'Завершен',
        'cancelled' => 'Отменен',
        'failed' => 'Ошибка'
    );
    
    $status_color = isset($status_colors[$new_status]) ? $status_colors[$new_status] : '#6c757d';
    $status_name = isset($status_names[$new_status]) ? $status_names[$new_status] : $new_status;
    
    $email_message = '
    <html>
    <head>
        <title>Изменение статуса перевода</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #2c5aa0; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; }
            .status-update { background-color: white; padding: 15px; border-radius: 5px; margin: 20px 0; text-align: center; }
            .status-badge { padding: 8px 16px; border-radius: 20px; color: white; font-weight: bold; display: inline-block; margin: 10px 0; }
            .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>MoneyTransfer</h1>
                <p>Обновление статуса перевода</p>
            </div>
            <div class="content">
                <h2>Здравствуйте, ' . esc_html($user_name) . '!</h2>
                <p>Статус вашего перевода #' . esc_html($transfer_id) . ' был изменен.</p>
                
                <div class="status-update">
                    <h3>Новый статус:</h3>
                    <span class="status-badge" style="background-color: ' . $status_color . ';">' . esc_html($status_name) . '</span>
                </div>
                
                ' . (!empty($message) ? '<div style="background-color: white; padding: 15px; border-radius: 5px; margin: 20px 0;"><p><strong>Дополнительная информация:</strong></p><p>' . esc_html($message) . '</p></div>' : '') . '
                
                <p>Вы можете отследить статус перевода в вашем личном кабинете.</p>
            </div>
            <div class="footer">
                <p>&copy; ' . date('Y') . ' MoneyTransfer. Все права защищены.</p>
                <p>При возникновении вопросов обращайтесь в службу поддержки.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: MoneyTransfer <noreply@moneytransfer.su>'
    );
    
    return wp_mail($user_email, $subject, $email_message, $headers);
}

/**
 * Отправка восстановления пароля
 */
function mt_send_password_reset($user_email, $user_name, $reset_link) {
    $subject = 'Восстановление пароля - MoneyTransfer';
    
    $message = '
    <html>
    <head>
        <title>Восстановление пароля</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #dc3545; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; }
            .button { background-color: #dc3545; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0; }
            .warning { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>MoneyTransfer</h1>
                <p>Восстановление пароля</p>
            </div>
            <div class="content">
                <h2>Здравствуйте, ' . esc_html($user_name) . '!</h2>
                <p>Мы получили запрос на восстановление пароля для вашего аккаунта.</p>
                
                <p><a href="' . esc_url($reset_link) . '" class="button">Восстановить пароль</a></p>
                
                <div class="warning">
                    <p><strong>Внимание:</strong> Ссылка для восстановления пароля действительна в течение 24 часов.</p>
                </div>
                
                <p>Если вы не запрашивали восстановление пароля, просто проигнорируйте это письмо. Ваш пароль останется без изменений.</p>
                
                <p>Для безопасности не передавайте эту ссылку третьим лицам.</p>
            </div>
            <div class="footer">
                <p>&copy; ' . date('Y') . ' MoneyTransfer. Все права защищены.</p>
                <p>Если у вас возникли проблемы с восстановлением пароля, обратитесь в службу поддержки.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: MoneyTransfer <noreply@moneytransfer.su>'
    );
    
    return wp_mail($user_email, $subject, $message, $headers);
}

/**
 * Отправка уведомления администратору о новом переводе
 */
function mt_send_admin_transfer_notification($transfer_details) {
    $admin_email = get_option('admin_email');
    $subject = 'Новый перевод в системе - #' . $transfer_details['transfer_id'];
    
    $message = '
    <html>
    <head>
        <title>Уведомление администратору</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #6c757d; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; }
            .transfer-details { background-color: white; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .amount { font-size: 20px; font-weight: bold; color: #28a745; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>MoneyTransfer Admin</h1>
                <p>Новый перевод в системе</p>
            </div>
            <div class="content">
                <h2>Уведомление о новом переводе</h2>
                
                <div class="transfer-details">
                    <h3>Детали перевода:</h3>
                    <p><strong>ID перевода:</strong> ' . esc_html($transfer_details['transfer_id']) . '</p>
                    <p><strong>Сумма:</strong> <span class="amount">' . esc_html($transfer_details['amount']) . ' ' . esc_html($transfer_details['currency']) . '</span></p>
                    <p><strong>Отправитель:</strong> ' . esc_html($transfer_details['sender_name']) . ' (' . esc_html($transfer_details['sender_email']) . ')</p>
                    <p><strong>Получатель:</strong> ' . esc_html($transfer_details['recipient_name']) . ' (' . esc_html($transfer_details['recipient_email']) . ')</p>
                    <p><strong>Дата создания:</strong> ' . esc_html($transfer_details['date']) . '</p>
                    <p><strong>Статус:</strong> ' . esc_html($transfer_details['status']) . '</p>
                </div>
                
                <p>Перевод ожидает обработки в административной панели.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: MoneyTransfer System <system@moneytransfer.su>'
    );
    
    return wp_mail($admin_email, $subject, $message, $headers);
}

/**
 * Простая функция для отправки уведомлений
 */
function mt_send_simple_notification($to, $subject, $message, $is_html = true) {
    $headers = array();
    
    if ($is_html) {
        $headers[] = 'Content-Type: text/html; charset=UTF-8';
    }
    
    $headers[] = 'From: MoneyTransfer <noreply@moneytransfer.su>';
    
    return wp_mail($to, $subject, $message, $headers);
} 