
<?php

/*
|--------------------------------------------------------------------------
| Blue Horizon Beach Resort & Villas - Configuration
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'Blue Horizon Beach Resort & Villas');

/* Owner WhatsApp number: country code + number, without + or spaces */
define('OWNER_WHATSAPP', '919876543210');

/* MySQL / XAMPP database settings */
define('DB_HOST', 'localhost');
define('DB_NAME', 'blue_horizon');
define('DB_USER', 'root');
define('DB_PASS', '');

/* SMS OTP settings - configure real Twilio credentials to enable */
define('SMS_OTP_ENABLED', false);
define('TWILIO_ACCOUNT_SID', '');
define('TWILIO_AUTH_TOKEN', '');
define('TWILIO_FROM_NUMBER', '');

/* WhatsApp Cloud API settings - configure real credentials to enable */
define('WHATSAPP_CLOUD_ENABLED', false);
define('WHATSAPP_PHONE_NUMBER_ID', '');
define('WHATSAPP_ACCESS_TOKEN', '');
define('WHATSAPP_API_VERSION', 'v22.0');
define('WHATSAPP_TEMPLATE_NAME', 'booking_enquiry_notice');
define('WHATSAPP_TEMPLATE_LANGUAGE', 'en');

/**
 * Connect to MySQL using PDO.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST .
           ';dbname=' . DB_NAME .
           ';charset=utf8mb4';

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

/**
 * Send a JSON response and stop execution.
 */
function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $data,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );

    exit;
}

/**
 * Send an approved WhatsApp template to the resort owner.
 * Requires valid WhatsApp Cloud API credentials and an approved template.
 */
function notifyOwnerWhatsApp(
    string $reference,
    string $name,
    string $phone,
    string $checkin,
    string $checkout,
    string $room
): bool {
    if (
        !WHATSAPP_CLOUD_ENABLED ||
        WHATSAPP_PHONE_NUMBER_ID === '' ||
        WHATSAPP_ACCESS_TOKEN === ''
    ) {
        return false;
    }

    if (!function_exists('curl_init')) {
        return false;
    }

    $url = 'https://graph.facebook.com/' .
        WHATSAPP_API_VERSION . '/' .
        WHATSAPP_PHONE_NUMBER_ID . '/messages';

    $payload = [
        'messaging_product' => 'whatsapp',
        'to' => OWNER_WHATSAPP,
        'type' => 'template',
        'template' => [
            'name' => WHATSAPP_TEMPLATE_NAME,
            'language' => [
                'code' => WHATSAPP_TEMPLATE_LANGUAGE,
            ],
            'components' => [
                [
                    'type' => 'body',
                    'parameters' => [
                        ['type' => 'text', 'text' => $reference],
                        ['type' => 'text', 'text' => $name],
                        ['type' => 'text', 'text' => $phone],
                        ['type' => 'text', 'text' => $checkin],
                        ['type' => 'text', 'text' => $checkout],
                        ['type' => 'text', 'text' => $room],
                    ],
                ],
            ],
        ],
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . WHATSAPP_ACCESS_TOKEN,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    return $response !== false &&
           $httpCode >= 200 &&
           $httpCode < 300;
}
