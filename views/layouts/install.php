<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统安装 - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .install-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
            color: #6c757d;
        }
        .step.active {
            background: #0d6efd;
            color: white;
        }
        .step.completed {
            background: #198754;
            color: white;
        }
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        .form-section:last-child {
            border-bottom: none;
        }
        .form-section h5 {
            color: #495057;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card install-card">
                    <div class="card-header bg-white py-4 text-center">
                        <h2 class="mb-2"><i class="bi bi-camera-video text-primary me-2"></i><?= APP_NAME ?></h2>
                        <p class="text-muted mb-0">系统安装向导</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="step-indicator">
                            <div class="step active" id="step1">1</div>
                            <div class="step" id="step2">2</div>
                            <div class="step" id="step3">3</div>
                        </div>

                        <?php if ($errors = Session::getFlash('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= escape($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if ($error = Session::getFlash('error')): ?>
                            <div class="alert alert-danger"><?= escape($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="<?= url('/install') ?>" id="installForm">
                            <div class="form-section">
                                <h5><i class="bi bi-database me-2"></i>数据库配置</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库主机</label>
                                        <input type="text" name="db_host" class="form-control" value="<?= Session::getFlash('old')['db_host'] ?? '127.0.0.1' ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">端口</label>
                                        <input type="text" name="db_port" class="form-control" value="<?= Session::getFlash('old')['db_port'] ?? '3306' ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库名称 *</label>
                                        <input type="text" name="db_name" class="form-control" value="<?= Session::getFlash('old')['db_name'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">表前缀</label>
                                        <input type="text" name="db_prefix" class="form-control" value="<?= Session::getFlash('old')['db_prefix'] ?? 'pd_' ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库用户名 *</label>
                                        <input type="text" name="db_user" class="form-control" value="<?= Session::getFlash('old')['db_user'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">数据库密码</label>
                                        <input type="password" name="db_pass" class="form-control" value="<?= Session::getFlash('old')['db_pass'] ?? '' ?>">
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary" id="testDbBtn">
                                    <i class="bi bi-plug"></i> 测试连接
                                </button>
                                <span id="dbTestResult" class="ms-2"></span>
                            </div>

                            <div class="form-section">
                                <h5><i class="bi bi-gear me-2"></i>站点配置</h5>
                                <div class="mb-3">
                                    <label class="form-label">站点名称 *</label>
                                    <input type="text" name="site_name" class="form-control" value="<?= Session::getFlash('old')['site_name'] ?? '订单排单管理系统' ?>" required>
                                </div>
                            </div>

                            <div class="form-section">
                                <h5><i class="bi bi-person-badge me-2"></i>管理员账户</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">管理员用户名 *</label>
                                        <input type="text" name="admin_username" class="form-control" value="<?= Session::getFlash('old')['admin_username'] ?? '' ?>" required>
                                        <small class="text-muted">3-50个字符</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">管理员邮箱 *</label>
                                        <input type="email" name="admin_email" class="form-control" value="<?= Session::getFlash('old')['admin_email'] ?? '' ?>" required>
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
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-rocket-takeoff me-2"></i>开始安装
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(function() {
            $('#testDbBtn').click(function() {
                var btn = $(this);
                var result = $('#dbTestResult');
                
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>测试中...');
                result.html('');
                
                $.post('/install/test-db', {
                    db_host: $('[name="db_host"]').val(),
                    db_port: $('[name="db_port"]').val(),
                    db_name: $('[name="db_name"]').val(),
                    db_user: $('[name="db_user"]').val(),
                    db_pass: $('[name="db_pass"]').val()
                }, function(res) {
                    btn.prop('disabled', false).html('<i class="bi bi-plug"></i> 测试连接');
                    if (res.success) {
                        result.html('<span class="text-success"><i class="bi bi-check-circle"></i> ' + res.message + '</span>');
                    } else {
                        result.html('<span class="text-danger"><i class="bi bi-x-circle"></i> ' + res.message + '</span>');
                    }
                });
            });
            
            $('#installForm').submit(function() {
                var btn = $(this).find('button[type="submit"]');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>安装中，请稍候...');
            });
        });
    </script>
</body>
</html>
