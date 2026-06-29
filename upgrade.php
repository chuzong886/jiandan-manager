<?php
define('APP_VERSION', '1.0.1');
define('APP_NAME', '订单排单管理系统');

date_default_timezone_set('Asia/Shanghai');

if (session_status() === PHP_SESSION_NONE) {
    session_name('pd_session');
    session_start();
}

$configPath = __DIR__ . '/config.php';

if (!file_exists($configPath)) {
    die('<h1>系统未安装</h1><p>请先完成系统安装。</p>');
}

require_once $configPath;

if (!defined('DB_NAME') || DB_NAME === '') {
    die('<h1>系统未安装</h1><p>请先完成系统安装。</p>');
}

$message = '';
$error = '';
$upgradeResults = [];

try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die('<h1>数据库连接失败</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>');
}

$prefix = DB_PREFIX;

$tablesToCreate = [
    'tickets' => "CREATE TABLE IF NOT EXISTS `{$prefix}tickets` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `ticket_no` VARCHAR(30) NOT NULL COMMENT '工单号',
        `user_id` INT UNSIGNED NOT NULL COMMENT '用户ID',
        `assigned_to` INT UNSIGNED DEFAULT NULL COMMENT '分配给谁',
        `subject` VARCHAR(200) NOT NULL COMMENT '标题',
        `category` VARCHAR(50) NOT NULL DEFAULT 'other' COMMENT '分类',
        `content` TEXT NOT NULL COMMENT '内容',
        `status` ENUM('open', 'in_progress', 'closed') NOT NULL DEFAULT 'open' COMMENT '状态',
        `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium' COMMENT '优先级',
        `closed_at` DATETIME DEFAULT NULL COMMENT '关闭时间',
        `created_at` DATETIME NOT NULL,
        `updated_at` DATETIME DEFAULT NULL,
        INDEX `idx_ticket_no` (`ticket_no`),
        INDEX `idx_user` (`user_id`),
        INDEX `idx_assigned` (`assigned_to`),
        INDEX `idx_status` (`status`),
        INDEX `idx_created` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='工单表'",
    
    'ticket_replies' => "CREATE TABLE IF NOT EXISTS `{$prefix}ticket_replies` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `ticket_id` INT UNSIGNED NOT NULL COMMENT '工单ID',
        `user_id` INT UNSIGNED NOT NULL COMMENT '回复用户ID',
        `content` TEXT NOT NULL COMMENT '回复内容',
        `is_internal` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否内部回复',
        `created_at` DATETIME NOT NULL,
        INDEX `idx_ticket` (`ticket_id`),
        INDEX `idx_user` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='工单回复表'",
    
    'editor_favorites' => "CREATE TABLE IF NOT EXISTS `{$prefix}editor_favorites` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT UNSIGNED NOT NULL COMMENT '用户ID',
        `editor_id` INT UNSIGNED NOT NULL COMMENT '剪辑师ID',
        `created_at` DATETIME NOT NULL,
        UNIQUE KEY `uk_user_editor` (`user_id`, `editor_id`),
        INDEX `idx_user` (`user_id`),
        INDEX `idx_editor` (`editor_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='剪辑师收藏表'"
];

$ticketsTableFixes = [
    'add_ticket_no' => "ALTER TABLE `{$prefix}tickets` ADD COLUMN `ticket_no` VARCHAR(30) NOT NULL COMMENT '工单号' AFTER `id`",
    'add_ticket_no_index' => "ALTER TABLE `{$prefix}tickets` ADD INDEX `idx_ticket_no` (`ticket_no`)",
    'rename_title_to_subject' => "ALTER TABLE `{$prefix}tickets` CHANGE `title` `subject` VARCHAR(200) NOT NULL COMMENT '标题'",
    'add_category' => "ALTER TABLE `{$prefix}tickets` ADD COLUMN `category` VARCHAR(50) NOT NULL DEFAULT 'other' COMMENT '分类' AFTER `subject`",
    'fix_priority' => "ALTER TABLE `{$prefix}tickets` MODIFY `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium' COMMENT '优先级'"
];

$columnsToAdd = [
    'users' => [
        'editor_introduction' => "ALTER TABLE `{$prefix}users` ADD COLUMN `editor_introduction` TEXT DEFAULT NULL COMMENT '剪辑师简介' AFTER `editor_age`",
        'editor_portfolio' => "ALTER TABLE `{$prefix}users` ADD COLUMN `editor_portfolio` VARCHAR(500) DEFAULT NULL COMMENT '作品集链接' AFTER `editor_introduction`"
    ]
];

function columnExists($pdo, $table, $column) {
    $sql = "SHOW COLUMNS FROM `{$table}` LIKE '{$column}'";
    $result = $pdo->query($sql)->fetch();
    return !empty($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upgrade'])) {
    try {
        foreach ($tablesToCreate as $tableName => $sql) {
            $fullTableName = $prefix . $tableName;
            
            $checkSql = "SHOW TABLES LIKE '{$fullTableName}'";
            $result = $pdo->query($checkSql)->fetch();
            
            if ($result) {
                $upgradeResults['table_' . $tableName] = [
                    'status' => 'exists',
                    'message' => "表 {$fullTableName} 已存在，跳过"
                ];
                
                if ($tableName === 'tickets') {
                    if (!columnExists($pdo, $fullTableName, 'ticket_no')) {
                        try {
                            $pdo->exec($ticketsTableFixes['add_ticket_no']);
                            $pdo->exec($ticketsTableFixes['add_ticket_no_index']);
                            $upgradeResults['fix_ticket_no'] = [
                                'status' => 'created',
                                'message' => "字段 tickets.ticket_no 添加成功"
                            ];
                        } catch (PDOException $e) {
                            $upgradeResults['fix_ticket_no'] = [
                                'status' => 'error',
                                'message' => "添加 ticket_no 失败: " . $e->getMessage()
                            ];
                        }
                    }
                    
                    if (!columnExists($pdo, $fullTableName, 'category')) {
                        try {
                            $pdo->exec($ticketsTableFixes['add_category']);
                            $upgradeResults['fix_category'] = [
                                'status' => 'created',
                                'message' => "字段 tickets.category 添加成功"
                            ];
                        } catch (PDOException $e) {
                            $upgradeResults['fix_category'] = [
                                'status' => 'error',
                                'message' => "添加 category 失败: " . $e->getMessage()
                            ];
                        }
                    }
                    
                    if (columnExists($pdo, $fullTableName, 'title') && !columnExists($pdo, $fullTableName, 'subject')) {
                        try {
                            $pdo->exec($ticketsTableFixes['rename_title_to_subject']);
                            $upgradeResults['fix_subject'] = [
                                'status' => 'created',
                                'message' => "字段 tickets.title 重命名为 subject 成功"
                            ];
                        } catch (PDOException $e) {
                            $upgradeResults['fix_subject'] = [
                                'status' => 'error',
                                'message' => "重命名字段失败: " . $e->getMessage()
                            ];
                        }
                    }
                    
                    try {
                        $pdo->exec($ticketsTableFixes['fix_priority']);
                        $upgradeResults['fix_priority'] = [
                            'status' => 'created',
                            'message' => "字段 tickets.priority 类型更新成功"
                        ];
                    } catch (PDOException $e) {
                        $upgradeResults['fix_priority'] = [
                            'status' => 'exists',
                            'message' => "priority 字段已是正确类型"
                        ];
                    }
                }
            } else {
                $pdo->exec($sql);
                $upgradeResults['table_' . $tableName] = [
                    'status' => 'created',
                    'message' => "表 {$fullTableName} 创建成功"
                ];
            }
        }
        
        foreach ($columnsToAdd as $tableName => $columns) {
            $fullTableName = $prefix . $tableName;
            
            foreach ($columns as $columnName => $sql) {
                if (columnExists($pdo, $fullTableName, $columnName)) {
                    $upgradeResults['column_' . $columnName] = [
                        'status' => 'exists',
                        'message' => "字段 {$tableName}.{$columnName} 已存在，跳过"
                    ];
                } else {
                    $pdo->exec($sql);
                    $upgradeResults['column_' . $columnName] = [
                        'status' => 'created',
                        'message' => "字段 {$tableName}.{$columnName} 添加成功"
                    ];
                }
            }
        }
        
        $message = '数据库升级完成！';
        
    } catch (PDOException $e) {
        $error = '升级失败: ' . $e->getMessage();
    }
}

$existingTables = [];
foreach (array_keys($tablesToCreate) as $tableName) {
    $fullTableName = $prefix . $tableName;
    $checkSql = "SHOW TABLES LIKE '{$fullTableName}'";
    $result = $pdo->query($checkSql)->fetch();
    $existingTables[$tableName] = !empty($result);
}

$existingColumns = [];
foreach ($columnsToAdd as $tableName => $columns) {
    $fullTableName = $prefix . $tableName;
    foreach ($columns as $columnName => $sql) {
        $existingColumns[$columnName] = columnExists($pdo, $fullTableName, $columnName);
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>数据库升级 - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 40px 0; }
        .upgrade-card { border: none; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .table-status { font-size: 0.9rem; }
        .table-status .badge { font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card upgrade-card">
                    <div class="card-header bg-white py-4 text-center">
                        <h2 class="mb-2">🔧 数据库升级</h2>
                        <p class="text-muted mb-0">版本 <?= APP_VERSION ?></p>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($message): ?>
                            <div class="alert alert-success">
                                <h5>✓ <?= $message ?></h5>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($upgradeResults)): ?>
                            <div class="mb-4">
                                <h5>升级结果：</h5>
                                <ul class="list-group">
                                    <?php foreach ($upgradeResults as $key => $result): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <?= htmlspecialchars($result['message']) ?>
                                            <span class="badge <?= $result['status'] === 'created' ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= $result['status'] === 'created' ? '已创建' : '已存在' ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <h5>📋 需要检查的表：</h5>
                            <table class="table table-status">
                                <thead>
                                    <tr>
                                        <th>表名</th>
                                        <th>状态</th>
                                        <th>说明</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code><?= $prefix ?>tickets</code></td>
                                        <td>
                                            <?php if ($existingTables['tickets']): ?>
                                                <span class="badge bg-success">已存在</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">缺少</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>工单表</td>
                                    </tr>
                                    <tr>
                                        <td><code><?= $prefix ?>ticket_replies</code></td>
                                        <td>
                                            <?php if ($existingTables['ticket_replies']): ?>
                                                <span class="badge bg-success">已存在</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">缺少</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>工单回复表</td>
                                    </tr>
                                    <tr>
                                        <td><code><?= $prefix ?>editor_favorites</code></td>
                                        <td>
                                            <?php if ($existingTables['editor_favorites']): ?>
                                                <span class="badge bg-success">已存在</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">缺少</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>剪辑师收藏表</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mb-4">
                            <h5>📋 需要检查的字段：</h5>
                            <table class="table table-status">
                                <thead>
                                    <tr>
                                        <th>字段</th>
                                        <th>状态</th>
                                        <th>说明</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>users.editor_introduction</code></td>
                                        <td>
                                            <?php if ($existingColumns['editor_introduction']): ?>
                                                <span class="badge bg-success">已存在</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">缺少</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>剪辑师简介</td>
                                    </tr>
                                    <tr>
                                        <td><code>users.editor_portfolio</code></td>
                                        <td>
                                            <?php if ($existingColumns['editor_portfolio']): ?>
                                                <span class="badge bg-success">已存在</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">缺少</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>作品集链接</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if (!$message): ?>
                        <form method="POST">
                            <div class="d-grid gap-2">
                                <button type="submit" name="upgrade" class="btn btn-primary btn-lg">
                                    🚀 执行升级
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    返回首页
                                </a>
                            </div>
                        </form>
                        <?php else: ?>
                        <div class="d-grid">
                            <a href="index.php" class="btn btn-success btn-lg">
                                ✅ 升级完成，前往首页
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
