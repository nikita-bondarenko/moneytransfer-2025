# Настройка SMTP mail.ru для WordPress

Данная инструкция поможет вам настроить отправку писем через SMTP mail.ru в вашем WordPress проекте.

## Что было добавлено

1. **Настройки в wp-config.php** - базовые константы для SMTP
2. **Must-Use Plugin** - `wordpress/wp-content/mu-plugins/smtp-mailru-config.php`
3. **Административная панель** - для управления и тестирования

## Пошаговая настройка

### 1. Подготовка аккаунта mail.ru

1. Войдите в свой аккаунт на mail.ru
2. Перейдите в настройки безопасности
3. Включите "Доступ по протоколу IMAP/POP3/SMTP"
4. Рекомендуется создать пароль приложения для SMTP

### 2. Настройка WordPress

Откройте файл `wordpress/wp-config.php` и заполните следующие константы:

```php
// SMTP настройки для mail.ru
define('WPMS_SMTP_USER', 'your-email@mail.ru'); // Ваш email на mail.ru
define('WPMS_SMTP_PASS', 'your-password'); // Пароль или пароль приложения
define('WPMS_MAIL_FROM', 'your-email@mail.ru'); // Email отправителя
```

### 3. Параметры SMTP mail.ru

По умолчанию настроены следующие параметры:

- **SMTP Host**: smtp.mail.ru
- **SMTP Port**: 465 (SSL) или 587 (TLS)
- **Шифрование**: SSL/TLS
- **Аутентификация**: Включена

### 4. Тестирование

1. Зайдите в админку WordPress
2. Перейдите в "Настройки" → "SMTP mail.ru"
3. Введите тестовый email и нажмите "Отправить тестовое письмо"

## Использование в коде

### Простая отправка письма

```php
$to = 'recipient@example.com';
$subject = 'Тема письма';
$message = 'Текст письма';
$headers = array('Content-Type: text/html; charset=UTF-8');

$result = wp_mail($to, $subject, $message, $headers);

if ($result) {
    echo 'Письмо отправлено';
} else {
    echo 'Ошибка отправки';
}
```

### Отправка HTML письма

```php
$to = 'recipient@example.com';
$subject = 'HTML письмо';
$message = '
<html>
<head>
    <title>Заголовок письма</title>
</head>
<body>
    <h1>Привет!</h1>
    <p>Это HTML письмо от MoneyTransfer.</p>
</body>
</html>
';

$headers = array(
    'Content-Type: text/html; charset=UTF-8',
    'From: MoneyTransfer <noreply@moneytransfer.su>'
);

wp_mail($to, $subject, $message, $headers);
```

### Отправка письма с вложением

```php
$to = 'recipient@example.com';
$subject = 'Письмо с вложением';
$message = 'Письмо с прикрепленным файлом';
$headers = array('Content-Type: text/html; charset=UTF-8');
$attachments = array('/path/to/file.pdf');

wp_mail($to, $subject, $message, $headers, $attachments);
```

## Настройки SMTP

Все настройки можно изменить в `wp-config.php`:

```php
// Основные настройки
define('WPMS_ON', true); // Включить SMTP
define('WPMS_SMTP_HOST', 'smtp.mail.ru'); // SMTP сервер
define('WPMS_SMTP_PORT', 465); // Порт (465 для SSL, 587 для TLS)
define('WPMS_SSL', 'ssl'); // Тип шифрования (ssl/tls)
define('WPMS_SMTP_AUTH', true); // Аутентификация
define('WPMS_SMTP_USER', 'your-email@mail.ru'); // Логин
define('WPMS_SMTP_PASS', 'your-password'); // Пароль
define('WPMS_SMTP_AUTOTLS', true); // Автоматический TLS

// Настройки отправителя
define('WPMS_MAIL_FROM', 'your-email@mail.ru'); // Email отправителя
define('WPMS_MAIL_FROM_NAME', 'MoneyTransfer'); // Имя отправителя
```

## Отладка

Для включения отладки SMTP добавьте в `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

Логи будут записываться в `/wp-content/debug.log`.

## Возможные проблемы и решения

### 1. Ошибка аутентификации
- Проверьте правильность email и пароля
- Используйте пароль приложения вместо основного пароля
- Убедитесь что включен доступ по SMTP в настройках mail.ru

### 2. Ошибка соединения
- Проверьте настройки файрвола
- Убедитесь что порт 465 или 587 не заблокирован
- Попробуйте изменить тип шифрования (SSL/TLS)

### 3. Письма не доходят
- Проверьте папку "Спам" у получателя
- Убедитесь что email отправителя совпадает с email аккаунта
- Проверьте лимиты отправки mail.ru

### 4. Ошибки SSL/TLS
- Добавлены специальные настройки SSL в коде
- При необходимости можно отключить проверку сертификатов

## Безопасность

1. **Используйте пароли приложений** вместо основного пароля
2. **Не храните пароли в открытом виде** - используйте переменные окружения
3. **Ограничьте доступ** к файлу wp-config.php
4. **Регулярно меняйте пароли** для SMTP аккаунта

## Поддержка

Если у вас возникли проблемы:

1. Проверьте логи в `/wp-content/debug.log`
2. Используйте тестовую страницу в админке WordPress
3. Проверьте настройки аккаунта mail.ru
4. Убедитесь что все константы заполнены правильно

## Альтернативные порты и настройки

### Для TLS (порт 587):
```php
define('WPMS_SMTP_PORT', 587);
define('WPMS_SSL', 'tls');
```

### Для старых серверов:
```php
define('WPMS_SMTP_PORT', 25);
define('WPMS_SSL', '');
```

**Рекомендуется использовать SSL (порт 465) для максимальной безопасности.** 