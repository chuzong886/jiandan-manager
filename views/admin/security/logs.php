<?php
$title = '操作日志';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-clock-history me-2"></i>操作日志</h4>
    <a href="<?= url('/admin/security') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>返回安全设置
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($logs)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox fs-1"></i>
            <p class="mt-2">暂无操作日志</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="60">ID</th>
                        <th width="120">用户</th>
                        <th width="150">操作类型</th>
                        <th>详情</th>
                        <th width="130">IP地址</th>
                        <th width="170">时间</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= $log['id'] ?></td>
                        <td>
                            <?php if ($log['user_id']): ?>
                            <a href="<?= url('/admin/users/' . $log['user_id']) ?>">
                                <?= escape($log['username'] ?? '未知') ?>
                            </a>
                            <?php else: ?>
                            <span class="text-muted">系统</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $actionLabels = [
                                'login' => '<span class="badge bg-primary">登录</span>',
                                'logout' => '<span class="badge bg-secondary">登出</span>',
                                'register' => '<span class="badge bg-success">注册</span>',
                                'order_create' => '<span class="badge bg-info">创建订单</span>',
                                'order_accept' => '<span class="badge bg-info">接单</span>',
                                'order_complete' => '<span class="badge bg-success">完成订单</span>',
                                'order_cancel' => '<span class="badge bg-danger">取消订单</span>',
                                'user_update' => '<span class="badge bg-warning">更新用户</span>',
                                'user_delete' => '<span class="badge bg-danger">删除用户</span>',
                                'security_settings_update' => '<span class="badge bg-warning">更新安全设置</span>',
                                'withdrawal_approve' => '<span class="badge bg-success">批准提现</span>',
                                'withdrawal_reject' => '<span class="badge bg-danger">拒绝提现</span>',
                                'email_verify' => '<span class="badge bg-info">邮箱验证</span>',
                            ];
                            echo $actionLabels[$log['action']] ?? '<span class="badge bg-secondary">' . escape($log['action']) . '</span>';
                            ?>
                        </td>
                        <td><?= escape($log['details'] ?? '-') ?></td>
                        <td><code><?= escape($log['ip']) ?></code></td>
                        <td><?= format_date($log['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
