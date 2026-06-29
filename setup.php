<?php
define('APP_VERSION', '1.0.0');
define('APP_NAME', '订单排单管理系统');
define('SESSION_NAME', 'pd_session');
define('SESSION_LIFETIME', 7200);
define('HASH_COST', 12);
define('DEBUG_MODE', true);

date_default_timezone_set('Asia/Shanghai');

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

$configPath = __DIR__ . '/config.php';
$lockPath = __DIR__ . '/install.lock';

if (file_exists($lockPath)) {
    die('<h1>系统已安装</h1><p>如需重新安装，请删除 install.lock 文件。</p><p><a href="index.php">返回首页</a></p>');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? '127.0.0.1';
    $dbPort = $_POST['db_port'] ?? '3306';
    $dbName = trim($_POST['db_name'] ?? '');
    $dbUser = trim($_POST['db_user'] ?? '');
    $dbPass = $_POST['db_pass'] ?? '';
    $dbPrefix = trim($_POST['db_prefix'] ?? 'pd_');
    $siteName = trim($_POST['site_name'] ?? '订单排单管理系统');
    $adminUsername = trim($_POST['admin_username'] ?? '');
    $adminPassword = $_POST['admin_password'] ?? '';
    $adminEmail = trim($_POST['admin_email'] ?? '');

    if (empty($dbName) || empty($dbUser) || empty($adminUsername) || empty($adminPassword) || empty($adminEmail)) {
        $error = '请填写所有必填项';
    } elseif (strlen($adminPassword) < 6) {
        $error = '管理员密码至少6个字符';
    } elseif (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        $error = '请输入有效的邮箱地址';
    } else {
        try {
            $dsn = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
            $pdo = new PDO($dsn, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$dbName}`");
            
            $sqlFile = __DIR__ . '/install/database.sql';
            if (!file_exists($sqlFile)) {
                throw new Exception('数据库SQL文件不存在');
            }
            
            $sql = file_get_contents($sqlFile);
            $sql = str_replace('{prefix}', $dbPrefix, $sql);
            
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

require_once __DIR__ . '/helpers/functions.php';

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

function url(\$path = '', \$full = false) {
    \$protocol = isset(\$_SERVER['HTTPS']) && \$_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    \$host = \$_SERVER['HTTP_HOST'] ?? 'localhost';
    \$baseUrl = \$protocol . '://' . \$host;
    
    if (\$full) {
        return \$baseUrl . '/' . ltrim(\$path, '/');
    }
    
    return '/' . ltrim(\$path, '/');
}

function asset(\$path = '') {
    \$protocol = isset(\$_SERVER['HTTPS']) && \$_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    \$host = \$_SERVER['HTTP_HOST'] ?? 'localhost';
    \$baseUrl = \$protocol . '://' . \$host;
    return \$baseUrl . '/assets/' . ltrim(\$path, '/');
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

function get_site_name() {
    static \$siteName = null;
    
    if (\$siteName === null) {
        try {
            \$settingModel = new SettingModel();
            \$siteName = \$settingModel->get('site_name', SITE_NAME);
        } catch (Exception \$e) {
            \$siteName = SITE_NAME;
        }
    }
    
    return \$siteName;
}

function get_setting(\$key, \$default = '') {
    static \$settings = [];
    
    if (empty(\$settings)) {
        try {
            \$settingModel = new SettingModel();
            \$settings = \$settingModel->getAll();
        } catch (Exception \$e) {
            \$settings = [];
        }
    }
    
    return \$settings[\$key] ?? \$default;
}

function is_installed() {
    return file_exists(__DIR__ . '/config.php') && defined('DB_NAME') && DB_NAME !== '';
}
";
            
            if (file_put_contents($configPath, $configContent) === false) {
                throw new Exception('配置文件写入失败，请检查目录权限');
            }
            
            file_put_contents($lockPath, date('Y-m-d H:i:s'));
            
            $message = '安装成功！请使用您设置的账号登录。';
            
        } catch (PDOException $e) {
            $error = '数据库错误: ' . $e->getMessage();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统安装 - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 40px 0; }
        .install-card { border: none; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .form-section { margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #e9ecef; }
        .form-section:last-child { border-bottom: none; }
        .form-section h5 { color: #495057; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card install-card">
                    <div class="card-header bg-white py-4 text-center">
                        <h2 class="mb-2">🎬 <?= APP_NAME ?></h2>
                        <p class="text-muted mb-0">系统安装向导</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($message): ?>
                            <div class="alert alert-success">
                                <h5>✓ <?= $message ?></h5>
                                <p class="mb-0"><a href="index.php" class="btn btn-success">前往登录</a></p>
                            </div>
                        <?php elseif ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <?php if (!$message): ?>
                        <form method="POST">
                            <div class="form-section">
                                <h5>📦 数据库配置</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库主机</label>
                                        <input type="text" name="db_host" class="form-control" value="127.0.0.1" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">端口</label>
                                        <input type="text" name="db_port" class="form-control" value="3306">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库名称 *</label>
                                        <input type="text" name="db_name" class="form-control" required placeholder="请先在宝塔创建数据库">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">表前缀</label>
                                        <input type="text" name="db_prefix" class="form-control" value="pd_">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库用户名 *</label>
                                        <input type="text" name="db_user" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库密码</label>
                                        <input type="password" name="db_pass" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h5>⚙️ 站点配置</h5>
                                <div class="mb-3">
                                    <label class="form-label">站点名称 *</label>
                                    <input type="text" name="site_name" class="form-control" value="订单排单管理系统" required>
                                </div>
                            </div>

                            <div class="form-section">
                                <h5>👤 管理员账户</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">管理员用户名 *</label>
                                        <input type="text" name="admin_username" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">管理员邮箱 *</label>
                                        <input type="email" name="admin_email" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">管理员密码 *</label>
                                        <input type="password" name="admin_password" class="form-control" required>
                                        <small class="text-muted">至少6个字符</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">确认密码 *</label>
                                        <input type="password" name="admin_password_confirm" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">🚀 开始安装</button>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
