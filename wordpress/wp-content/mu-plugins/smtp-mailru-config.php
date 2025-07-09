<?php
/**
 * SMTP настройки для mail.ru
 * Этот файл автоматически загружается WordPress как обязательный плагин
 */

// Предотвращаем прямой доступ к файлу
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Настройка PHPMailer для работы с SMTP mail.ru
 */
add_action('phpmailer_init', 'configure_mailru_smtp');

function configure_mailru_smtp($phpmailer) {
    // Проверяем, что SMTP настройки включены
    if (!defined('WPMS_ON') || !WPMS_ON) {
        return;
    }

    // Настройка SMTP
    $phpmailer->isSMTP();
    $phpmailer->Host       = defined('WPMS_SMTP_HOST') ? WPMS_SMTP_HOST : 'smtp.mail.ru';
    $phpmailer->SMTPAuth   = defined('WPMS_SMTP_AUTH') ? WPMS_SMTP_AUTH : true;
    $phpmailer->Port       = defined('WPMS_SMTP_PORT') ? WPMS_SMTP_PORT : 465;
    $phpmailer->Username   = defined('WPMS_SMTP_USER') ? WPMS_SMTP_USER : '';
    $phpmailer->Password   = defined('WPMS_SMTP_PASS') ? WPMS_SMTP_PASS : '';
    $phpmailer->SMTPSecure = defined('WPMS_SSL') ? WPMS_SSL : 'ssl';
    
    // Дополнительные настройки для mail.ru
    $phpmailer->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    
    // Настройки отправителя
    if (defined('WPMS_MAIL_FROM') && !empty(WPMS_MAIL_FROM)) {
        $phpmailer->From = WPMS_MAIL_FROM;
    }
    
    if (defined('WPMS_MAIL_FROM_NAME') && !empty(WPMS_MAIL_FROM_NAME)) {
        $phpmailer->FromName = WPMS_MAIL_FROM_NAME;
    }
    
    // Включаем отладку SMTP (можно отключить в продакшене)
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $phpmailer->SMTPDebug = 2;
        $phpmailer->Debugoutput = 'error_log';
    }
}

/**
 * Настройка адреса отправителя по умолчанию
 */
add_filter('wp_mail_from', 'custom_wp_mail_from');
function custom_wp_mail_from($original_email_address) {
    if (defined('WPMS_MAIL_FROM') && !empty(WPMS_MAIL_FROM)) {
        return WPMS_MAIL_FROM;
    }
    return $original_email_address;
}

/**
 * Настройка имени отправителя по умолчанию
 */
add_filter('wp_mail_from_name', 'custom_wp_mail_from_name');
function custom_wp_mail_from_name($original_email_from) {
    if (defined('WPMS_MAIL_FROM_NAME') && !empty(WPMS_MAIL_FROM_NAME)) {
        return WPMS_MAIL_FROM_NAME;
    }
    return $original_email_from;
}

/**
 * Функция для тестирования отправки письма
 * Можно вызвать через WordPress админку или специальный endpoint
 */
function test_mailru_smtp() {
    $to = 'test@example.com'; // Замените на ваш email для теста
    $subject = 'Тест SMTP mail.ru';
    $message = 'Это тестовое письмо для проверки работы SMTP через mail.ru';
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    $result = wp_mail($to, $subject, $message, $headers);
    
    if ($result) {
        error_log('SMTP mail.ru: Письмо успешно отправлено');
        return true;
    } else {
        error_log('SMTP mail.ru: Ошибка при отправке письма');
        return false;
    }
}

/**
 * Добавляем AJAX endpoint для тестирования (только для администраторов)
 */
add_action('wp_ajax_test_smtp_mailru', 'ajax_test_smtp_mailru');
function ajax_test_smtp_mailru() {
    // Проверяем права доступа
    if (!current_user_can('manage_options')) {
        wp_die('Недостаточно прав доступа');
    }
    
    // Проверяем nonce для безопасности
    if (!wp_verify_nonce($_POST['nonce'], 'test_smtp_nonce')) {
        wp_die('Ошибка безопасности');
    }
    
    $test_email = sanitize_email($_POST['test_email']);
    if (!is_email($test_email)) {
        wp_send_json_error('Неверный email адрес');
    }
    
    // Отправляем тестовое письмо
    $subject = 'Тест SMTP mail.ru от ' . get_bloginfo('name');
    $message = '<h2>Тестовое письмо</h2>';
    $message .= '<p>Это тестовое письмо для проверки настроек SMTP через mail.ru</p>';
    $message .= '<p>Дата отправки: ' . current_time('mysql') . '</p>';
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . (defined('WPMS_MAIL_FROM_NAME') ? WPMS_MAIL_FROM_NAME : get_bloginfo('name')) . ' <' . (defined('WPMS_MAIL_FROM') ? WPMS_MAIL_FROM : get_option('admin_email')) . '>'
    );
    
    $result = wp_mail($test_email, $subject, $message, $headers);
    
    if ($result) {
        wp_send_json_success('Тестовое письмо успешно отправлено на ' . $test_email);
    } else {
        wp_send_json_error('Ошибка при отправке тестового письма');
    }
}

/**
 * Добавляем страницу настроек в админку WordPress
 */
add_action('admin_menu', 'add_smtp_mailru_admin_page');
function add_smtp_mailru_admin_page() {
    add_options_page(
        'Настройки SMTP mail.ru',
        'SMTP mail.ru',
        'manage_options',
        'smtp-mailru-settings',
        'smtp_mailru_admin_page'
    );
}

function smtp_mailru_admin_page() {
    ?>
    <div class="wrap">
        <h1>Настройки SMTP mail.ru</h1>
        
        <div class="card">
            <h2>Текущие настройки</h2>
            <table class="form-table">
                <tr>
                    <th>SMTP Host:</th>
                    <td><?php echo defined('WPMS_SMTP_HOST') ? WPMS_SMTP_HOST : 'Не настроено'; ?></td>
                </tr>
                <tr>
                    <th>SMTP Port:</th>
                    <td><?php echo defined('WPMS_SMTP_PORT') ? WPMS_SMTP_PORT : 'Не настроено'; ?></td>
                </tr>
                <tr>
                    <th>Шифрование:</th>
                    <td><?php echo defined('WPMS_SSL') ? WPMS_SSL : 'Не настроено'; ?></td>
                </tr>
                <tr>
                    <th>Email отправителя:</th>
                    <td><?php echo defined('WPMS_MAIL_FROM') && !empty(WPMS_MAIL_FROM) ? WPMS_MAIL_FROM : 'Не настроено'; ?></td>
                </tr>
                <tr>
                    <th>Имя отправителя:</th>
                    <td><?php echo defined('WPMS_MAIL_FROM_NAME') && !empty(WPMS_MAIL_FROM_NAME) ? WPMS_MAIL_FROM_NAME : 'Не настроено'; ?></td>
                </tr>
            </table>
        </div>
        
        <div class="card">
            <h2>Тест отправки письма</h2>
            <form id="smtp-test-form">
                <table class="form-table">
                    <tr>
                        <th><label for="test_email">Email для теста:</label></th>
                        <td>
                            <input type="email" id="test_email" name="test_email" class="regular-text" required>
                            <p class="description">Введите email адрес для отправки тестового письма</p>
                        </td>
                    </tr>
                </table>
                <p class="submit">
                    <button type="submit" class="button button-primary">Отправить тестовое письмо</button>
                </p>
                <?php wp_nonce_field('test_smtp_nonce', 'test_smtp_nonce'); ?>
            </form>
            <div id="test-result"></div>
        </div>
        
        <div class="card">
            <h2>Инструкция по настройке</h2>
            <ol>
                <li>Откройте файл <code>wp-config.php</code></li>
                <li>Найдите строки с настройками SMTP mail.ru</li>
                <li>Заполните следующие поля:
                    <ul>
                        <li><code>WPMS_SMTP_USER</code> - ваш email на mail.ru</li>
                        <li><code>WPMS_SMTP_PASS</code> - пароль от email или пароль приложения</li>
                        <li><code>WPMS_MAIL_FROM</code> - email отправителя (тот же что и WPMS_SMTP_USER)</li>
                    </ul>
                </li>
                <li>Сохраните файл</li>
                <li>Проверьте отправку тестового письма выше</li>
            </ol>
            
            <h3>Важные замечания:</h3>
            <ul>
                <li>Рекомендуется использовать пароль приложения вместо основного пароля</li>
                <li>Убедитесь что в настройках mail.ru включен доступ по SMTP</li>
                <li>Порт 465 используется для SSL, порт 587 для TLS</li>
            </ul>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        $('#smtp-test-form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $result = $('#test-result');
            var $button = $form.find('button[type="submit"]');
            
            $button.prop('disabled', true).text('Отправка...');
            $result.html('');
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'test_smtp_mailru',
                    test_email: $('#test_email').val(),
                    nonce: $('#test_smtp_nonce').val()
                },
                success: function(response) {
                    if (response.success) {
                        $result.html('<div class="notice notice-success"><p>' + response.data + '</p></div>');
                    } else {
                        $result.html('<div class="notice notice-error"><p>' + response.data + '</p></div>');
                    }
                },
                error: function() {
                    $result.html('<div class="notice notice-error"><p>Произошла ошибка при отправке запроса</p></div>');
                },
                complete: function() {
                    $button.prop('disabled', false).text('Отправить тестовое письмо');
                }
            });
        });
    });
    </script>
    
    <style>
    .card {
        margin: 20px 0;
        padding: 20px;
        background: white;
        border: 1px solid #ccd0d4;
        box-shadow: 0 1px 1px rgba(0,0,0,.04);
    }
    .card h2 {
        margin-top: 0;
    }
    #test-result {
        margin-top: 20px;
    }
    </style>
    <?php
} 