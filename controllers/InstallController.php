<?php
class InstallController extends Controller {
    public function index() {
        if (is_installed()) {
            redirect('/');
        }
        
        View::setLayout('layouts/install');
        $this->view('install/index');
    }
    
    public function testDb() {
        if (is_installed()) {
            json_response(['success' => false, 'message' => '系统已安装']);
        }
        
        $host = $_POST['db_host'] ?? '127.0.0.1';
        $port = $_POST['db_port'] ?? '3306';
        $name = $_POST['db_name'] ?? '';
        $user = $_POST['db_user'] ?? '';
        $pass = $_POST['db_pass'] ?? '';
        
        if (empty($name) || empty($user)) {
            json_response(['success' => false, 'message' => '请填写数据库名称和用户名']);
        }
        
        $result = Database::testConnection($host, $port, $name, $user, $pass);
        
        if ($result === true) {
            json_response(['success' => true, 'message' => '数据库连接成功']);
        } else {
            json_response(['success' => false, 'message' => '数据库连接失败: ' . $result]);
        }
    }
    
    public function install() {
        if (is_installed()) {
            redirect('/');
        }
        
        $errors = $this->validate($_POST, [
            'db_host' => 'required',
            'db_name' => 'required',
            'db_user' => 'required',
            'site_name' => 'required',
            'admin_username' => 'required|min:3|max:50',
            'admin_password' => 'required|min:6',
            'admin_email' => 'required|email'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/install');
        }
        
        $dbHost = $_POST['db_host'];
        $dbPort = $_POST['db_port'] ?? '3306';
        $dbName = $_POST['db_name'];
        $dbUser = $_POST['db_user'];
        $dbPass = $_POST['db_pass'] ?? '';
        $dbPrefix = $_POST['db_prefix'] ?? 'pd_';
        
        $siteName = $_POST['site_name'];
        $adminUsername = $_POST['admin_username'];
        $adminPassword = $_POST['admin_password'];
        $adminEmail = $_POST['admin_email'];
        
        $testResult = Database::testConnection($dbHost, $dbPort, $dbName, $dbUser, $dbPass);
        if ($testResult !== true) {
            Session::flash('error', '数据库连接失败: ' . $testResult);
            Session::flash('old', $_POST);
            redirect('/install');
        }
        
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $siteUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        
        $configContent = "<?php
define('APP_VERSION', '1.0.0');
define('APP_NAME', '订单排单管理系统');

define('DB_HOST', '{$dbHost}');
define('DB_PORT', '{$dbPort}');
define('DB_NAME', '{$dbName}');
define('DB_USER', '{$dbUser}');
define('DB_PASS', '{$dbPass}');
define('DB_PREFIX', '{$dbPrefix}');
define('DB_CHARSET', 'utf8mb4');

define('SITE_URL', '{$siteUrl}');
define('SITE_NAME', '{$siteName}');
define('UPLOAD_PATH', __DIR__ . '/uploads');
define('MAX_UPLOAD_SIZE', 100 * 1024 * 1024);

define('SESSION_NAME', 'pd_session');
define('SESSION_LIFETIME', 7200);

define('HASH_COST', 12);

define('DEBUG_MODE', false);

date_default_timezone_set('Asia/Shanghai');

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

spl_autoload_register(function (\$class) {
    \$paths = [
        __DIR__ . '/core/',
        __DIR__ . '/controllers/',
        __DIR__ . '/models/',
        __DIR__ . '/helpers/'
    ];
    
    foreach (\$paths as \$path) {
        \$file = \$path . \$class . '.php';
        if (file_exists(\$file)) {
            require_once \$file;
            return;
        }
    }
});

function url(\$path = '') {
    return SITE_URL . '/' . ltrim(\$path, '/');
}

function asset(\$path = '') {
    return SITE_URL . '/assets/' . ltrim(\$path, '/');
}

function redirect(\$url) {
    header('Location: ' . \$url);
    exit;
}

function json_response(\$data, \$code = 200) {
    http_response_code(\$code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(\$data, JSON_UNESCAPED_UNICODE);
    exit;
}

function escape(\$string) {
    return htmlspecialchars(\$string, ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
    if (!isset(\$_SESSION['csrf_token'])) {
        \$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return \$_SESSION['csrf_token'];
}

function verify_csrf_token(\$token) {
    return isset(\$_SESSION['csrf_token']) && hash_equals(\$_SESSION['csrf_token'], \$token);
}

function is_installed() {
    return file_exists(__DIR__ . '/config.php') && defined('DB_NAME') && DB_NAME !== '';
}
";
        
        $configFile = dirname(__DIR__) . '/config.php';
        if (file_put_contents($configFile, $configContent) === false) {
            Session::flash('error', '配置文件写入失败，请检查目录权限');
            redirect('/install');
        }
        
        require_once $configFile;
        
        $sqlFile = dirname(__DIR__) . '/install/database.sql';
        $sql = file_get_contents($sqlFile);
        $sql = str_replace('{prefix}', $dbPrefix, $sql);
        
        try {
            $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
            $pdo = new PDO($dsn, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    $pdo->exec($statement);
                }
            }
            
            $hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
            
            $stmt = $pdo->prepare("INSERT INTO `{$dbPrefix}users` (username, password, email, level, status, created_at) VALUES (?, ?, ?, 5, 'active', NOW())");
            $stmt->execute([$adminUsername, $hashedPassword, $adminEmail]);
            
            $stmt = $pdo->prepare("UPDATE `{$dbPrefix}settings` SET `value` = ? WHERE `key` = 'site_name'");
            $stmt->execute(['"' . $siteName . '"']);
            
            file_put_contents(dirname(__DIR__) . '/install.lock', date('Y-m-d H:i:s'));
            
            Session::flash('success', '系统安装成功！请使用您设置的账号登录。');
            redirect('/login');
            
        } catch (PDOException $e) {
            if (file_exists($configFile)) {
                unlink($configFile);
            }
            Session::flash('error', '数据库初始化失败: ' . $e->getMessage());
            Session::flash('old', $_POST);
            redirect('/install');
        }
    }
}
