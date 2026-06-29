<?php
$title = '安全设置';
?>

<div class="row">
    <div class="col-12">
        <form method="POST" action="<?= url('/admin/security/settings') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>安全设置</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">最大登录尝试次数</label>
                                <input type="number" name="max_login_attempts" class="form-control" 
                                       value="<?= $settings['max_login_attempts'] ?? 5 ?>">
                                <small class="text-muted">超过此次数将锁定账户</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">锁定时间（分钟）</label>
                                <input type="number" name="login_lockout_minutes" class="form-control" 
                                       value="<?= $settings['login_lockout_minutes'] ?? 30 ?>">
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="enable_captcha" class="form-check-input" id="enable_captcha"
                                           <?= ($settings['enable_captcha'] ?? true) ? 'checked' : '' ?>>
                                    <label for="enable_captcha" class="form-check-label">启用验证码</label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="enable_email_verify" class="form-check-input" id="enable_email_verify"
                                           <?= ($settings['enable_email_verify'] ?? false) ? 'checked' : '' ?>>
                                    <label for="enable_email_verify" class="form-check-label">启用邮箱验证</label>
                                </div>
                                <small class="text-muted">启用后，新用户注册需验证邮箱才能登录</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>邮件设置 (SMTP)</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">SMTP服务器</label>
                                <input type="text" name="smtp_host" class="form-control" id="smtp_host"
                                       value="<?= $settings['smtp_host'] ?? '' ?>" placeholder="例如：smtp.163.com">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">端口</label>
                                    <input type="number" name="smtp_port" class="form-control" id="smtp_port"
                                           value="<?= $settings['smtp_port'] ?? 587 ?>">
                                    <small class="text-muted">SSL: 465, TLS: 587</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">用户名</label>
                                    <input type="text" name="smtp_user" class="form-control" id="smtp_user"
                                           value="<?= $settings['smtp_user'] ?? '' ?>" placeholder="完整邮箱地址">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">密码 / 授权码</label>
                                <input type="password" name="smtp_pass" class="form-control" id="smtp_pass"
                                       placeholder="留空则不修改">
                                <small class="text-muted">网易邮箱需使用授权码，非登录密码</small>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">发件人邮箱</label>
                                    <input type="email" name="smtp_from" class="form-control" id="smtp_from"
                                           value="<?= $settings['smtp_from'] ?? '' ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">发件人名称</label>
                                    <input type="text" name="smtp_from_name" class="form-control" 
                                           value="<?= $settings['smtp_from_name'] ?? SITE_NAME ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-lg me-1"></i>保存所有设置
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-lg" id="testConnection">
                        <i class="bi bi-plug me-1"></i>测试连接
                    </button>
                    <button type="button" class="btn btn-outline-info btn-lg" id="sendTestEmail">
                        <i class="bi bi-send me-1"></i>发送测试邮件
                    </button>
                </div>
                <div id="testResult" class="mt-3" style="display:none;"></div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>常见邮箱SMTP配置</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>邮箱</th>
                            <th>SMTP服务器</th>
                            <th>端口</th>
                            <th>备注</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>网易163</td>
                            <td>smtp.163.com</td>
                            <td>465/587</td>
                            <td><span class="text-danger">需授权码</span></td>
                        </tr>
                        <tr>
                            <td>网易126</td>
                            <td>smtp.126.com</td>
                            <td>465/587</td>
                            <td><span class="text-danger">需授权码</span></td>
                        </tr>
                        <tr>
                            <td>QQ邮箱</td>
                            <td>smtp.qq.com</td>
                            <td>465/587</td>
                            <td><span class="text-danger">需授权码</span></td>
                        </tr>
                        <tr>
                            <td>Gmail</td>
                            <td>smtp.gmail.com</td>
                            <td>587</td>
                            <td><span class="text-danger">需应用密码</span></td>
                        </tr>
                        <tr>
                            <td>阿里企业邮箱</td>
                            <td>smtp.qiye.aliyun.com</td>
                            <td>465</td>
                            <td>登录密码</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>操作日志</h5>
        <a href="<?= url('/admin/security/logs') ?>" class="btn btn-sm btn-outline-primary">查看全部</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>用户</th>
                        <th>操作</th>
                        <th>详情</th>
                        <th>IP</th>
                        <th>时间</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $logModel = new LogModel();
                    $logs = $logModel->getRecentLogs(10);
                    ?>
                    <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">暂无日志</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= escape($log['username'] ?? '系统') ?></td>
                            <td><?= escape($log['action']) ?></td>
                            <td><?= escape(truncate($log['details'] ?? '', 50)) ?></td>
                            <td><code><?= escape($log['ip']) ?></code></td>
                            <td><?= format_date($log['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('#testConnection').click(function() {
        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>测试中...');
        
        $.ajax({
            url: baseUrl + '/admin/security/test-smtp',
            type: 'POST',
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                var alertClass = res.success ? 'alert-success' : 'alert-danger';
                $('#testResult').html('<div class="alert ' + alertClass + ' mb-0">' + res.message + '</div>').show();
            },
            error: function() {
                $('#testResult').html('<div class="alert alert-danger mb-0">请求失败</div>').show();
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-plug me-1"></i>测试连接');
            }
        });
    });
    
    $('#sendTestEmail').click(function() {
        var testEmail = prompt('请输入接收测试邮件的邮箱地址：');
        if (!testEmail) return;
        
        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>发送中...');
        
        $.ajax({
            url: baseUrl + '/admin/security/send-test-email',
            type: 'POST',
            data: { 
                csrf_token: '<?= csrf_token() ?>',
                email: testEmail
            },
            dataType: 'json',
            success: function(res) {
                var alertClass = res.success ? 'alert-success' : 'alert-danger';
                $('#testResult').html('<div class="alert ' + alertClass + ' mb-0">' + res.message + '</div>').show();
            },
            error: function() {
                $('#testResult').html('<div class="alert alert-danger mb-0">请求失败</div>').show();
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>发送测试邮件');
            }
        });
    });
});
</script>
