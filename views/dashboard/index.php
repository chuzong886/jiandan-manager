<?php
$title = '仪表盘';
?>

<?php if (!empty($announcements)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-megaphone me-2"></i>系统公告</h5>
            </div>
            <div class="card-body p-0">
                <?php foreach ($announcements as $index => $announcement): ?>
                <div class="p-3 <?= $index < count($announcements) - 1 ? 'border-bottom' : '' ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <?php if ($announcement['is_pinned']): ?>
                            <i class="bi bi-pin-angle-fill text-warning me-1" title="置顶"></i>
                            <?php endif; ?>
                            <strong class="<?= match($announcement['type']) {
                                'warning' => 'text-warning',
                                'danger' => 'text-danger',
                                'success' => 'text-success',
                                default => ''
                            } ?>">
                                <?= escape($announcement['title']) ?>
                            </strong>
                        </div>
                        <small class="text-muted"><?= format_date($announcement['created_at']) ?></small>
                    </div>
                    <div class="mt-2 text-muted">
                        <?= nl2br(escape(truncate($announcement['content'], 200))) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">总订单</div>
                        <div class="fs-2 fw-bold"><?= $orderStats['total'] ?? 0 ?></div>
                    </div>
                    <div class="fs-1 text-primary opacity-25">
                        <i class="bi bi-list-task"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php if ($level >= 3): ?>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">待接单</div>
                        <div class="fs-2 fw-bold"><?= $orderStats['pending'] ?? 0 ?></div>
                    </div>
                    <div class="fs-1 text-warning opacity-25">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">进行中</div>
                        <div class="fs-2 fw-bold"><?= ($orderStats['accepted'] ?? 0) + ($orderStats['in_progress'] ?? 0) ?></div>
                    </div>
                    <div class="fs-1 text-info opacity-25">
                        <i class="bi bi-play-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">已完成</div>
                        <div class="fs-2 fw-bold"><?= $orderStats['completed'] ?? 0 ?></div>
                    </div>
                    <div class="fs-1 text-success opacity-25">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($level >= 4): ?>
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>最近订单</h5>
                <a href="<?= url('/orders') ?>" class="btn btn-sm btn-outline-primary">查看全部</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>订单号</th>
                                <th>标题</th>
                                <th>客户</th>
                                <th>状态</th>
                                <th>截止日期</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">暂无订单</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><code><?= escape($order['order_no']) ?></code></td>
                                    <td>
                                        <a href="<?= url('/orders/' . $order['id']) ?>">
                                            <?= escape(truncate($order['title'], 30)) ?>
                                        </a>
                                    </td>
                                    <td><?= escape($order['client_name'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge bg-<?= order_status_class($order['status']) ?>">
                                            <?= order_status_name($order['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= escape($order['deadline']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>用户统计</h5>
            </div>
            <div class="card-body">
                <div class="mb-3 d-flex justify-content-between">
                    <span>总用户</span>
                    <strong><?= $userStats['total'] ?? 0 ?></strong>
                </div>
                <div class="mb-3 d-flex justify-content-between">
                    <span>普通会员</span>
                    <strong><?= $userStats['members'] ?? 0 ?></strong>
                </div>
                <div class="mb-3 d-flex justify-content-between">
                    <span>高级会员</span>
                    <strong><?= $userStats['premium'] ?? 0 ?></strong>
                </div>
                <div class="mb-3 d-flex justify-content-between">
                    <span>剪辑师</span>
                    <strong><?= $userStats['editors'] ?? 0 ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>管理员</span>
                    <strong><?= $userStats['managers'] ?? 0 ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<?php elseif ($level == 3): ?>
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-inbox me-2"></i>待接单任务</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>标题</th>
                                <th>类型</th>
                                <th>截止日期</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pendingOrders)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">暂无待接单任务</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach (array_slice($pendingOrders, 0, 5) as $order): ?>
                                <tr>
                                    <td>
                                        <a href="<?= url('/orders/' . $order['id']) ?>">
                                            <?= escape(truncate($order['title'], 25)) ?>
                                        </a>
                                    </td>
                                    <td><?= escape($order['video_type_name'] ?? '-') ?></td>
                                    <td><?= escape($order['deadline']) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary btn-accept-order" data-id="<?= $order['id'] ?>">
                                            接单
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-briefcase me-2"></i>我的任务</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>标题</th>
                                <th>状态</th>
                                <th>截止日期</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($myOrders)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">暂无任务</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach (array_slice($myOrders, 0, 5) as $order): ?>
                                <tr>
                                    <td>
                                        <a href="<?= url('/orders/' . $order['id']) ?>">
                                            <?= escape(truncate($order['title'], 25)) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= order_status_class($order['status']) ?>">
                                            <?= order_status_name($order['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= escape($order['deadline']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<?php if ($level <= 2): ?>
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card h-100 border-start border-4 border-warning">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="card-title">
                    <i class="bi bi-star-fill text-warning me-2"></i>
                    <?= $level == 1 ? '升级高级会员' : '续费高级会员' ?>
                </h5>
                <p class="card-text text-muted mb-2">
                    <?php if ($level == 2 && !empty($user['premium_expire_at'])): ?>
                    当前有效期：<?= date('Y-m-d', strtotime($user['premium_expire_at'])) ?>
                    <?php else: ?>
                    享受专属特权与优惠
                    <?php endif; ?>
                </p>
                <a href="<?= url('/premium') ?>" class="btn btn-warning mt-2">
                    <i class="bi bi-star-fill me-1"></i><?= $level == 1 ? '立即升级' : '立即续费' ?>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card h-100 border-start border-4 border-info">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="card-title">
                    <i class="bi bi-person-badge me-2"></i>
                    申请成为剪辑师
                </h5>
                <button type="button" class="btn btn-outline-info mt-2" data-bs-toggle="modal" data-bs-target="#editorApplicationModal">
                    立即申请
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>我的订单</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>订单号</th>
                                <th>标题</th>
                                <th>状态</th>
                                <th>截止日期</th>
                                <th>创建时间</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($myOrders)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">暂无订单</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach (array_slice($myOrders, 0, 10) as $order): ?>
                                <tr>
                                    <td><code><?= escape($order['order_no']) ?></code></td>
                                    <td>
                                        <a href="<?= url('/orders/' . $order['id']) ?>">
                                            <?= escape(truncate($order['title'], 30)) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= order_status_class($order['status']) ?>">
                                            <?= order_status_name($order['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= escape($order['deadline']) ?></td>
                                    <td><?= format_date($order['created_at'], 'Y-m-d') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i>日历视图</h5>
                <a href="<?= url('/orders/calendar') ?>" class="btn btn-sm btn-outline-primary">全屏查看</a>
            </div>
            <div class="card-body">
                <div id="calendar" style="min-height: 400px;"></div>
            </div>
        </div>
    </div>
</div>

<?php
$extraCss = ['https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css'];
$extraJs = ['https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js', 'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/zh-cn.js'];
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'zh-cn',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: '/orders/api/list',
        eventClick: function(info) {
            window.location.href = info.event.url;
        }
    });
    calendar.render();
});

$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.btn-accept-order').click(function() {
        var btn = $(this);
        var orderId = btn.data('id');
        
        if (!confirm('确定要接取这个订单吗？')) return;
        
        btn.prop('disabled', true).text('处理中...');
        
        $.post('/orders/' + orderId + '/accept', function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false).text('接单');
            }
        });
    });
    
    $('#editorApplicationForm').submit(function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.text();
        
        submitBtn.prop('disabled', true).text('提交中...');
        
        $.ajax({
            url: baseUrl + '/editor-application/apply',
            type: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            data: form.serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    $('#editorApplicationModal').modal('hide');
                    form[0].reset();
                    location.reload();
                } else {
                    alert(res.message);
                    if (res.errors) {
                        var errorMessages = [];
                        for (var field in res.errors) {
                            errorMessages.push(res.errors[field]);
                        }
                        alert(errorMessages.join('\n'));
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', xhr.responseText);
                alert('提交失败：' + (xhr.responseText || error));
            },
            complete: function() {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
});
</script>

<?php if ($level <= 2): ?>
<div class="modal fade" id="editorApplicationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-badge me-2"></i>申请成为剪辑师</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editorApplicationForm">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">姓名 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">手机号 <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="phone" name="phone" pattern="^1[3-9]\d{9}$" required>
                        <div class="form-text">请输入11位手机号码</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">住址 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="address" name="address" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="introduction" class="form-label">自我介绍 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="introduction" name="introduction" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="portfolio_url" class="form-label">效果展示（作品链接） <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="portfolio_url" name="portfolio_url" placeholder="请输入您的作品展示链接" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                    <button type="submit" class="btn btn-primary">提交申请</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
