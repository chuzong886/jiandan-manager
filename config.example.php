<?php
define('APP_VERSION', '1.0.0');
define('APP_NAME', '订单排单管理系统');

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');
define('DB_PREFIX', 'pd_');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', '');
define('UPLOAD_PATH', __DIR__ . '/uploads');
define('MAX_UPLOAD_SIZE', 100 * 1024 * 1024);

define('SESSION_NAME', 'pd_session');
define('SESSION_LIFETIME', 7200);

define('HASH_COST', 12);

define('DEBUG_MODE', true);

date_default_timezone_set('Asia/Shanghai');

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

require_once __DIR__ . '/helpers/functions.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/core/',
        __DIR__ . '/controllers/',
        __DIR__ . '/models/',
        __DIR__ . '/helpers/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

function url($path = '', $full = false) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $baseUrl = $protocol . '://' . $host;
    
    if ($full) {
        return $baseUrl . '/' . ltrim($path, '/');
    }
    
    return '/' . ltrim($path, '/');
}

function asset($path = '') {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $baseUrl = $protocol . '://' . $host;
    return $baseUrl . '/assets/' . ltrim($path, '/');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function json_response($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function get_site_name() {
    static $siteName = null;
    
    if ($siteName === null) {
        try {
            $settingModel = new SettingModel();
            $siteName = $settingModel->get('site_name', SITE_NAME);
        } catch (Exception $e) {
            $siteName = SITE_NAME;
        }
    }
    
    return $siteName;
}

function get_setting($key, $default = '') {
    static $settings = [];
    
    if (empty($settings)) {
        try {
            $settingModel = new SettingModel();
            $settings = $settingModel->getAll();
        } catch (Exception $e) {
            $settings = [];
        }
    }
    
    return $settings[$key] ?? $default;
}

function is_installed() {
    return file_exists(__DIR__ . '/config.php') && defined('DB_NAME') && DB_NAME !== '';
}
