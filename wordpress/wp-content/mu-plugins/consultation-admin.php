<?php
/**
 * Административная панель для управления заявками на консультацию
 * Интегрируется с системой SMTP mail.ru
 */

// Предотвращаем прямой доступ к файлу
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Создание кастомного типа записей для заявок
 */
add_action('init', 'create_consultation_post_type');
function create_consultation_post_type() {
    register_post_type('consultation_req', array(
        'labels' => array(
            'name' => 'Заявки на консультацию',
            'singular_name' => 'Заявка',
            'add_new' => 'Добавить заявку',
            'add_new_item' => 'Новая заявка',
            'edit_item' => 'Редактировать заявку',
            'new_item' => 'Новая заявка',
            'view_item' => 'Просмотр заявки',
            'search_items' => 'Поиск заявок',
            'not_found' => 'Заявки не найдены',
            'not_found_in_trash' => 'В корзине заявок нет',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-email-alt',
        'menu_position' => 25,
        'supports' => array('title', 'editor', 'custom-fields'),
        'capabilities' => array(
            'edit_post' => 'manage_options',
            'read_post' => 'manage_options',
            'delete_post' => 'manage_options',
            'edit_posts' => 'manage_options',
            'edit_others_posts' => 'manage_options',
            'publish_posts' => 'manage_options',
            'read_private_posts' => 'manage_options',
        ),
    ));
}

/**
 * Добавление кастомных колонок в список заявок
 */
add_filter('manage_consultation_req_posts_columns', 'consultation_custom_columns');
function consultation_custom_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = 'Заявка';
    $new_columns['client_name'] = 'Клиент';
    $new_columns['client_phone'] = 'Контакт';
    $new_columns['transfer_amount'] = 'Сумма';
    $new_columns['submission_status'] = 'Статус';
    $new_columns['date'] = 'Дата';
    
    return $new_columns;
}

/**
 * Заполнение кастомных колонок данными
 */
add_action('manage_consultation_req_posts_custom_column', 'consultation_custom_column_data', 10, 2);
function consultation_custom_column_data($column, $post_id) {
    switch ($column) {
        case 'client_name':
            echo esc_html(get_post_meta($post_id, 'client_name', true));
            break;
        case 'client_phone':
            $phone = get_post_meta($post_id, 'client_phone', true);
            echo esc_html($phone);
            if (!empty($phone)) {
                echo '<br><small>';
                if (strpos($phone, '@') !== false) {
                    echo '📧 Email';
                } elseif (strpos($phone, '+') !== false) {
                    echo '📞 Телефон';
                } else {
                    echo '💬 Мессенджер';
                }
                echo '</small>';
            }
            break;
        case 'transfer_amount':
            $amount = get_post_meta($post_id, 'transfer_amount', true);
            echo '<strong>' . esc_html($amount) . '</strong>';
            break;
        case 'submission_status':
            $status = get_post_meta($post_id, 'submission_status', true);
            $status_labels = array(
                'new' => '🔴 Новая',
                'in_progress' => '🟡 В работе',
                'contacted' => '🔵 Связались',
                'completed' => '🟢 Завершена',
                'cancelled' => '⚫ Отменена'
            );
            echo isset($status_labels[$status]) ? $status_labels[$status] : '❓ ' . esc_html($status);
            break;
    }
}

/**
 * Сортировка колонок
 */
add_filter('manage_edit-consultation_req_sortable_columns', 'consultation_sortable_columns');
function consultation_sortable_columns($columns) {
    $columns['client_name'] = 'client_name';
    $columns['transfer_amount'] = 'transfer_amount';
    $columns['submission_status'] = 'submission_status';
    return $columns;
}

/**
 * Метабокс с деталями заявки
 */
add_action('add_meta_boxes', 'consultation_add_meta_boxes');
function consultation_add_meta_boxes() {
    add_meta_box(
        'consultation_details',
        'Детали заявки',
        'consultation_details_callback',
        'consultation_req',
        'normal',
        'high'
    );
    
    add_meta_box(
        'consultation_actions',
        'Действия',
        'consultation_actions_callback',
        'consultation_req',
        'side',
        'high'
    );
}

function consultation_details_callback($post) {
    $data = json_decode($post->post_content, true);
    
    if (!$data) {
        echo '<p>Данные заявки недоступны.</p>';
        return;
    }
    
    wp_nonce_field('consultation_meta_nonce', 'consultation_nonce');
    ?>
    
    <style>
    .consultation-details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .detail-group { background: #f9f9f9; padding: 15px; border-radius: 5px; }
    .detail-group h4 { margin-top: 0; color: #333; }
    .detail-value { background: white; padding: 10px; border-radius: 3px; margin: 5px 0; }
    .status-select { width: 100%; padding: 8px; }
    .contact-info { background: #e7f3ff; border-left: 4px solid #2196F3; }
    .amount-info { background: #e8f5e8; border-left: 4px solid #4CAF50; }
    .technical-info { background: #f5f5f5; border-left: 4px solid #9E9E9E; }
    </style>
    
    <div class="consultation-details">
        <div class="detail-group contact-info">
            <h4>👤 Информация о клиенте</h4>
            <div class="detail-value">
                <strong>Имя:</strong> <?php echo esc_html($data['name']); ?>
            </div>
            <div class="detail-value">
                <strong>Контакт:</strong> <?php echo esc_html($data['phone']); ?>
                <?php if (is_email($data['phone'])): ?>
                    <br><small>📧 Email адрес</small>
                <?php elseif (strpos($data['phone'], '+') === 0): ?>
                    <br><small>📞 Телефон</small>
                <?php else: ?>
                    <br><small>💬 Мессенджер (Telegram/WhatsApp)</small>
                <?php endif; ?>
            </div>
            <div class="detail-value">
                <strong>Согласие на обработку данных:</strong> 
                <span style="color: <?php echo $data['agreement'] === 'Да' ? 'green' : 'red'; ?>;">
                    <?php echo esc_html($data['agreement']); ?>
                </span>
            </div>
        </div>
        
        <div class="detail-group amount-info">
            <h4>💰 Информация о переводе</h4>
            <div class="detail-value">
                <strong>Сумма и валюта:</strong><br>
                <span style="font-size: 18px; color: #2e7d32;"><?php echo esc_html($data['amount']); ?></span>
            </div>
            <div class="detail-value">
                <strong>Описание задачи:</strong><br>
                <?php echo nl2br(esc_html($data['message'])); ?>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <div class="detail-group technical-info">
            <h4>🔧 Техническая информация</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="detail-value">
                    <strong>Дата подачи:</strong><br>
                    <?php echo esc_html($data['submission_time']); ?>
                </div>
                <div class="detail-value">
                    <strong>IP адрес:</strong><br>
                    <?php echo esc_html($data['ip_address']); ?>
                </div>
                <div class="detail-value" style="grid-column: 1 / -1;">
                    <strong>User Agent:</strong><br>
                    <small><?php echo esc_html($data['user_agent']); ?></small>
                </div>
            </div>
        </div>
    </div>
    
    <?php
}

function consultation_actions_callback($post) {
    $current_status = get_post_meta($post->ID, 'submission_status', true);
    $data = json_decode($post->post_content, true);
    ?>
    
    <div style="margin-bottom: 15px;">
        <label for="consultation_status"><strong>Статус заявки:</strong></label>
        <select id="consultation_status" name="consultation_status" class="status-select">
            <option value="new" <?php selected($current_status, 'new'); ?>>🔴 Новая</option>
            <option value="in_progress" <?php selected($current_status, 'in_progress'); ?>>🟡 В работе</option>
            <option value="contacted" <?php selected($current_status, 'contacted'); ?>>🔵 Связались</option>
            <option value="completed" <?php selected($current_status, 'completed'); ?>>🟢 Завершена</option>
            <option value="cancelled" <?php selected($current_status, 'cancelled'); ?>>⚫ Отменена</option>
        </select>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="admin_notes"><strong>Заметки администратора:</strong></label>
        <textarea id="admin_notes" name="admin_notes" rows="4" style="width: 100%;"><?php 
            echo esc_textarea(get_post_meta($post->ID, 'admin_notes', true)); 
        ?></textarea>
    </div>
    
    <hr>
    
    <h4>📧 Быстрые действия</h4>
    
    <?php if (is_email($data['phone'])): ?>
    <button type="button" class="button button-primary" onclick="sendClientEmail('<?php echo $post->ID; ?>', 'confirmation')">
        Отправить подтверждение
    </button>
    
    <button type="button" class="button" onclick="sendClientEmail('<?php echo $post->ID; ?>', 'followup')">
        Отправить follow-up
    </button>
    <?php endif; ?>
    
    <button type="button" class="button" onclick="copyClientContact('<?php echo esc_js($data['phone']); ?>')">
        Копировать контакт
    </button>
    
    <hr>
    
    <h4>📊 Статистика</h4>
    <p><small>
        <strong>ID:</strong> <?php echo $post->ID; ?><br>
        <strong>Создано:</strong> <?php echo get_the_date('d.m.Y H:i', $post->ID); ?><br>
        <strong>Обновлено:</strong> <?php echo get_the_modified_date('d.m.Y H:i', $post->ID); ?>
    </small></p>
    
    <script>
    function sendClientEmail(postId, type) {
        if (confirm('Отправить письмо клиенту?')) {
            fetch(ajaxurl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'send_consultation_followup_email',
                    post_id: postId,
                    email_type: type,
                    nonce: '<?php echo wp_create_nonce('consultation_email_nonce'); ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.success ? 'Письмо отправлено!' : 'Ошибка: ' + data.data);
            });
        }
    }
    
    function copyClientContact(contact) {
        navigator.clipboard.writeText(contact).then(() => {
            alert('Контакт скопирован: ' + contact);
        });
    }
    </script>
    <?php
}

/**
 * Сохранение метаданных заявки
 */
add_action('save_post', 'save_consultation_meta');
function save_consultation_meta($post_id) {
    if (!isset($_POST['consultation_nonce']) || !wp_verify_nonce($_POST['consultation_nonce'], 'consultation_meta_nonce')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('manage_options')) {
        return;
    }
    
    if (isset($_POST['consultation_status'])) {
        update_post_meta($post_id, 'submission_status', sanitize_text_field($_POST['consultation_status']));
    }
    
    if (isset($_POST['admin_notes'])) {
        update_post_meta($post_id, 'admin_notes', sanitize_textarea_field($_POST['admin_notes']));
    }
}

/**
 * AJAX обработчик для отправки follow-up писем
 */
add_action('wp_ajax_send_consultation_followup_email', 'handle_consultation_followup_email');
function handle_consultation_followup_email() {
    if (!wp_verify_nonce($_POST['nonce'], 'consultation_email_nonce')) {
        wp_send_json_error('Ошибка безопасности');
    }
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Недостаточно прав');
    }
    
    $post_id = intval($_POST['post_id']);
    $email_type = sanitize_text_field($_POST['email_type']);
    
    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'consultation_req') {
        wp_send_json_error('Заявка не найдена');
    }
    
    $data = json_decode($post->post_content, true);
    if (!is_email($data['phone'])) {
        wp_send_json_error('Email клиента не найден');
    }
    
    $result = false;
    
    switch ($email_type) {
        case 'confirmation':
            $result = send_consultation_client_confirmation($data, $data['phone']);
            break;
        case 'followup':
            $result = send_consultation_followup($data, $data['phone']);
            break;
    }
    
    if ($result) {
        wp_send_json_success('Письмо успешно отправлено');
    } else {
        wp_send_json_error('Ошибка при отправке письма');
    }
}

/**
 * Отправка follow-up письма
 */
function send_consultation_followup($data, $client_email) {
    $subject = 'Следим за вашей заявкой - MoneyTransfer';
    
    $message = '
    <html>
    <head>
        <title>Follow-up по заявке</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #2c5aa0; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background-color: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
            .highlight { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>📞 MoneyTransfer</h1>
                <p>Обновление по вашей заявке</p>
            </div>
            
            <div class="content">
                <h2>Здравствуйте, ' . esc_html($data['name']) . '!</h2>
                <p>Мы хотели уточнить статус вашей заявки на консультацию по переводу <strong>' . esc_html($data['amount']) . '</strong>.</p>
                
                <div class="highlight">
                    <p><strong>Напоминаем детали:</strong></p>
                    <p>• Сумма: ' . esc_html($data['amount']) . '</p>
                    <p>• Задача: ' . esc_html($data['message']) . '</p>
                    <p>• Дата заявки: ' . esc_html($data['submission_time']) . '</p>
                </div>
                
                <p>Если вы еще заинтересованы в наших услугах, пожалуйста, свяжитесь с нами:</p>
                <p>📱 Telegram: @moneytransfer_support<br>
                   📞 WhatsApp: +7 XXX XXX-XX-XX</p>
                
                <p>С уважением,<br>Команда MoneyTransfer</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: MoneyTransfer <noreply@moneytransfer.su>'
    );
    
    return wp_mail($client_email, $subject, $message, $headers);
}

/**
 * Дашборд виджет с последними заявками
 */
add_action('wp_dashboard_setup', 'consultation_dashboard_widget');
function consultation_dashboard_widget() {
    wp_add_dashboard_widget(
        'consultation_latest',
        'Последние заявки на консультацию',
        'consultation_dashboard_widget_content'
    );
}

function consultation_dashboard_widget_content() {
    $recent_requests = get_posts(array(
        'post_type' => 'consultation_req',
        'posts_per_page' => 5,
        'post_status' => 'private'
    ));
    
    if (empty($recent_requests)) {
        echo '<p>Заявок пока нет.</p>';
        return;
    }
    
    echo '<style>
    .consultation-widget-item { 
        padding: 10px; 
        border-bottom: 1px solid #eee; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    .consultation-widget-item:last-child { border-bottom: none; }
    .consultation-status { 
        padding: 2px 8px; 
        border-radius: 12px; 
        font-size: 11px; 
        white-space: nowrap; 
    }
    </style>';
    
    foreach ($recent_requests as $request) {
        $data = json_decode($request->post_content, true);
        $status = get_post_meta($request->ID, 'submission_status', true);
        
        $status_colors = array(
            'new' => '#dc3545',
            'in_progress' => '#ffc107',
            'contacted' => '#17a2b8',
            'completed' => '#28a745',
            'cancelled' => '#6c757d'
        );
        
        $color = isset($status_colors[$status]) ? $status_colors[$status] : '#6c757d';
        
        echo '<div class="consultation-widget-item">';
        echo '<div>';
        echo '<strong>' . esc_html($data['name']) . '</strong><br>';
        echo '<small>' . esc_html($data['amount']) . ' • ' . human_time_diff(strtotime($request->post_date)) . ' назад</small>';
        echo '</div>';
        echo '<div>';
        echo '<span class="consultation-status" style="background-color: ' . $color . '; color: white;">' . $status . '</span><br>';
        echo '<a href="' . get_edit_post_link($request->ID) . '">Открыть</a>';
        echo '</div>';
        echo '</div>';
    }
    
    echo '<p style="text-align: center; margin-top: 15px;">';
    echo '<a href="edit.php?post_type=consultation_req" class="button">Все заявки</a>';
    echo '</p>';
} 