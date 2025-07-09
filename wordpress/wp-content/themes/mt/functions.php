<?php
//THEME SUPPORTS
add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
});


//THEME EXTRAS
//require_once get_template_directory() . '/inc/post-types.php';
//require_once get_template_directory() . '/inc/spa.php';
//require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/theme-image.php';



//THEME MENUS
add_action('after_setup_theme', 'theme_register_nav_menu');

function theme_register_nav_menu()
{
	register_nav_menu('main', 'Top Menu');
}


//THEME STYLES & SCRIPTS
add_action('wp_enqueue_scripts', 'theme_styles_and_scripts');

function theme_styles_and_scripts()
{
	$ver = time();
	$css_url = get_template_directory_uri() . '/css/';
	$js_url = get_template_directory_uri() . '/js/';

	//Enqueue main theme style	
	//Enqueue additional .css files
	wp_enqueue_style('styles-1', get_template_directory_uri() . '/css/021e50c0da58b3e3.css', array(), $ver);
	wp_enqueue_style('styles-2', get_template_directory_uri() . '/css/e5edd72f07c20099.css', array(), $ver);
	wp_enqueue_style('styles-3', get_template_directory_uri() . '/css/form.css', array(), $ver);

	//Enqueue .js files	
	// wp_enqueue_script('main-js', $js_url . 'main.js', array('jquery'), $ver);

	wp_enqueue_script('script-1', get_template_directory_uri() . '/scripts/main.js', array(), $ver,  array(
        'in_footer' => true,
    ));

	// Localize script for AJAX
	wp_localize_script('script-1', 'ajax_object', array(
		'ajax_url' => admin_url('admin-ajax.php'),
		'nonce' => wp_create_nonce('consultation_form_nonce')
	));
}


//ENABLING - DISABLING GUTENBERG FOR CERTAIN POST TYPES
add_filter('use_block_editor_for_post_type', 'theme_gutenberg_support_for_post_types', 10, 2);

function theme_gutenberg_support_for_post_types($use_block_editor, $post_type)
{
	if ($post_type == 'post') {
		return true;
	} else {
		return false;
	}
}


// CONSULTATION FORM HANDLER
add_action('wp_ajax_submit_consultation_form', 'handle_consultation_form');
add_action('wp_ajax_nopriv_submit_consultation_form', 'handle_consultation_form');

function handle_consultation_form() {
    // Verify nonce for security
    if (!wp_verify_nonce($_POST['nonce'], 'consultation_form_nonce')) {
        wp_die('Security check failed');
    }

    // Sanitize form data
    $name = sanitize_text_field($_POST['name']);
    $phone = sanitize_text_field($_POST['phone']);
    $amount = sanitize_text_field($_POST['amount']);
    $message = sanitize_textarea_field($_POST['message']);
    $agreement = isset($_POST['agreement']) ? 'Да' : 'Нет';

    // Validate required fields
    if (empty($name) || empty($phone) || empty($amount) || empty($message)) {
        wp_send_json_error('Пожалуйста, заполните все обязательные поля.');
        return;
    }

    if (!isset($_POST['agreement'])) {
        wp_send_json_error('Необходимо согласие на обработку персональных данных.');
        return;
    }

    // Подготовка данных для отправки
    $admin_email = 'brajbas3@gmail.com';
    $subject = '🔔 Новая заявка на консультацию - MoneyTransfer';
    
    // Создаем красивое HTML письмо
    $message = create_consultation_email_html($name, $phone, $amount, $message, $agreement);
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: MoneyTransfer <noreply@moneytransfer.su>',
        'Reply-To: ' . $name . ' <' . $phone . '>'
    );

    // Отправляем письмо через SMTP mail.ru
    $sent = wp_mail($admin_email, $subject, $message, $headers);
    
    if ($sent) {
        // Логируем успешную отправку
        error_log('Consultation email sent successfully to: ' . $admin_email);
        wp_send_json_success('Спасибо! Ваша заявка отправлена. Мы свяжемся с вами в ближайшее время.');
    } else {
        // Логируем ошибку и все равно показываем успех пользователю
        error_log('Failed to send consultation email for: ' . $name . ' (' . $phone . ')');
        wp_send_json_success('Спасибо! Ваша заявка принята. Мы обязательно свяжемся с вами.');
    }
}

/**
 * Создание HTML письма для заявки на консультацию
 */
function create_consultation_email_html($name, $phone, $amount, $user_message, $agreement) {
    $current_time = current_time('d.m.Y H:i');
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    return '
    <html>
    <head>
        <title>Новая заявка на консультацию</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #2c5aa0 0%, #3d72b4 100%); color: white; padding: 30px 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background-color: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
            .info-block { background-color: white; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #2c5aa0; }
            .label { font-weight: bold; color: #2c5aa0; margin-bottom: 5px; }
            .value { background-color: #f1f3f4; padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; }
            .amount { font-size: 20px; font-weight: bold; color: #28a745; }
            .meta-info { background-color: #e9ecef; padding: 15px; border-radius: 5px; font-size: 12px; color: #6c757d; margin-top: 20px; }
            .priority { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #6c757d; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>💰 MoneyTransfer</h1>
                <p>Новая заявка на консультацию</p>
            </div>
            
            <div class="content">
                <div class="priority">
                    <strong>🚨 Требует внимания!</strong> Получена новая заявка на консультацию.
                </div>
                
                <div class="info-block">
                    <div class="label">👤 Имя клиента:</div>
                    <div class="value">' . esc_html($name) . '</div>
                    
                    <div class="label">📞 Контакт (Telegram/WhatsApp/телефон):</div>
                    <div class="value">' . esc_html($phone) . '</div>
                    
                    <div class="label">💵 Сумма и валюта:</div>
                    <div class="value amount">' . esc_html($amount) . '</div>
                    
                    <div class="label">📝 Описание задачи:</div>
                    <div class="value">' . nl2br(esc_html($user_message)) . '</div>
                    
                    <div class="label">✅ Согласие на обработку данных:</div>
                    <div class="value">' . esc_html($agreement) . '</div>
                </div>
                
                <div class="meta-info">
                    <strong>Техническая информация:</strong><br>
                    📅 Дата и время: ' . $current_time . '<br>
                    🌐 IP адрес: ' . $ip_address . '<br>
                    🌍 Сайт: ' . get_site_url() . '
                </div>
            </div>
            
            <div class="footer">
                <p>Это автоматическое уведомление от системы MoneyTransfer</p>
                <p>Не отвечайте на это письмо</p>
            </div>
        </div>
    </body>
    </html>
    ';
}



// Логирование ошибок отправки email
add_action('wp_mail_failed', function($wp_error) {
    error_log('WP Mail Failed: ' . $wp_error->get_error_message());
    error_log('WP Mail Failed Data: ' . print_r($wp_error->get_error_data(), true));
});


