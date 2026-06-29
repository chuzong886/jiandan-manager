<?php
$title = '订单详情';
$level = Auth::level();
$userId = Auth::id();
$isClient = $order['user_id'] == $userId;
$isEditor = $order['editor_id'] == $userId;
$isAdmin = $level >= 4;

$displayPrice = $order['quoted_price'] ?? $order['price'];
$serviceFeeAmount = $displayPrice * ($serviceFeeRate / 100);
$editorEarnings = $displayPrice - $serviceFeeAmount;
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-file-text me-2"></i>
                    订单 #<?= escape($order['order_no']) ?>
                </h5>
                <span class="badge bg-<?= match($order['status']) {
                    'pending' => 'warning',
                    'accepted' => 'info',
                    'in_progress' => 'primary',
                    'revision' => 'orange',
                    'completed' => 'success',
                    'cancelled' => 'secondary',
                    default => 'secondary'
                } ?>">
                    <?= order_status_name($order['status']) ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>标题：</strong><br>
                        <?= escape($order['title']) ?>
                    </div>
                    <div class="col-md-6">
                        <strong>视频类型：</strong><br>
                        <?= escape($order['video_type_name'] ?? '-') ?>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>客户：</strong><br>
                        <?= escape($order['client_name'] ?? '-') ?>
                    </div>
                    <div class="col-md-6">
                        <strong>剪辑师：</strong><br>
                        <?= escape($order['editor_name'] ?? '待分配') ?>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>开始日期：</strong><br>
                        <?= escape($order['start_date']) ?>
                    </div>
                    <div class="col-md-4">
                        <strong>截止日期：</strong><br>
                        <?= escape($order['deadline']) ?>
                        <?php if (strtotime($order['deadline']) < time() && !in_array($order['status'], ['completed', 'cancelled'])): ?>
                            <span class="text-danger"><i class="bi bi-exclamation-circle"></i> 已超期</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <strong>优先级：</strong><br>
                        <?= match($order['priority']) {
                            'urgent' => '<span class="text-warning">紧急</span>',
                            'very_urgent' => '<span class="text-danger">非常紧急</span>',
                            default => '<span class="text-muted">普通</span>'
                        } ?>
                    </div>
                </div>
                
                <?php if (!empty($order['description'])): ?>
                <div class="mb-3">
                    <strong>描述：</strong><br>
                    <?= nl2br(escape($order['description'])) ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($order['requirements'])): ?>
                <div class="mb-3">
                    <strong>详细需求：</strong><br>
                    <?= nl2br(escape($order['requirements'])) ?>
                </div>
                <?php endif; ?>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-4">
                        <strong>订单金额：</strong><br>
                        <?php if ($order['quoted_price']): ?>
                            <span class="text-decoration-line-through text-muted">¥<?= number_format($order['price'], 2) ?></span>
                            <span class="fs-5 text-primary">¥<?= number_format($order['quoted_price'], 2) ?></span>
                        <?php else: ?>
                            <span class="fs-5">¥<?= number_format($order['price'], 2) ?></span>
                        <?php endif; ?>
                        <?php if ($isEditor && $serviceFeeRate > 0): ?>
                            <div class="mt-2 p-2 bg-light rounded">
                                <small>本订单将会扣除 <span class="text-danger fw-bold"><?= $serviceFeeRate ?>%</span> 的服务费，预计到手 <span class="text-danger fw-bold">¥<?= number_format($editorEarnings, 2) ?></span></small>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <?php if ($isClient || $isAdmin): ?>
                        <strong>最终价格：</strong><br>
                        <?php if ($order['final_price']): ?>
                            <span class="fs-5 text-success">¥<?= number_format($order['final_price'], 2) ?></span>
                            <?php if ($order['discount'] > 0): ?>
                                <br><small class="text-muted">已优惠 ¥<?= number_format($order['discount'], 2) ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">待确认</span>
                        <?php endif; ?>
                        <?php else: ?>
                        <strong>订单价格：</strong><br>
                        <span class="fs-5 text-primary">¥<?= number_format($displayPrice, 2) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <strong>支付状态：</strong><br>
                        <?php if ($order['paid']): ?>
                            <span class="badge bg-success">已支付</span>
                        <?php else: ?>
                            <span class="badge bg-warning">未支付</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($isEditor && $order['status'] === 'accepted'): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-currency-yen me-2"></i>提交报价</h5>
            </div>
            <div class="card-body">
                <form id="quoteForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="row align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">报价金额</label>
                            <div class="input-group">
                                <span class="input-group-text">¥</span>
                                <input type="number" name="price" class="form-control" 
                                       value="<?= $order['price'] ?>" min="1" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i>提交报价
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($isClient && $order['status'] === 'accepted' && !$order['final_price']): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-check-circle me-2"></i>确认价格</h5>
            </div>
            <div class="card-body">
                <form id="confirmPriceForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <p>剪辑师报价：<strong class="text-primary fs-5">¥<?= number_format($order['quoted_price'] ?? $order['price'], 2) ?></strong></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">优惠券代码（可选）</label>
                        <input type="text" name="coupon_code" class="form-control" placeholder="输入优惠券代码">
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i>确认并支付
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($isEditor && in_array($order['status'], ['in_progress', 'revision'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-check2-all me-2"></i>提交完成</h5>
            </div>
            <div class="card-body">
                <form id="completeForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">交付链接</label>
                        <input type="url" name="delivery_url" class="form-control" placeholder="输入交付文件链接">
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i>提交完成
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($isClient && $order['status'] === 'in_progress' && !empty($order['completion_requested_at'])): ?>
        <div class="card mb-4 border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-check-circle me-2"></i>剪辑师已完成</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($order['delivery_url'])): ?>
                <p>交付链接：<a href="<?= escape($order['delivery_url']) ?>" target="_blank"><?= escape($order['delivery_url']) ?></a></p>
                <?php endif; ?>
                <form id="confirmCompleteForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i>确认完成
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($isClient && $order['status'] === 'in_progress' && empty($order['completion_requested_at'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>申请修改</h5>
            </div>
            <div class="card-body">
                <form id="revisionForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">修改原因</label>
                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                        <small class="text-muted">剩余修改次数：<?= $maxRevisions - $order['revision_count'] ?>次</small>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-send me-1"></i>提交修改申请
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-chat-dots me-2"></i>订单沟通</h5>
            </div>
            <div class="card-body">
                <div id="commentsList" style="max-height: 400px; overflow-y: auto;">
                    <?php if (empty($comments)): ?>
                        <p class="text-muted text-center">暂无沟通记录</p>
                    <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong><?= escape($comment['user_name']) ?></strong>
                                <small class="text-muted"><?= format_date($comment['created_at']) ?></small>
                            </div>
                            <p class="mb-0"><?= nl2br(escape($comment['content'])) ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <hr>
                <form method="POST" action="<?= url('/orders/' . $order['id'] . '/comment') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <textarea name="content" class="form-control" rows="2" placeholder="输入消息..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>发送
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-gear me-2"></i>操作</h5>
            </div>
            <div class="card-body">
                <?php if ($isClient && $order['status'] === 'pending'): ?>
                <a href="<?= url('/orders/' . $order['id'] . '/edit') ?>" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-pencil me-1"></i>编辑订单
                </a>
                <?php endif; ?>
                
                <?php if ($isClient && in_array($order['status'], ['pending', 'accepted'])): ?>
                <button class="btn btn-outline-danger w-100 mb-2" id="btnCancel">
                    <i class="bi bi-x-lg me-1"></i>取消订单
                </button>
                <?php endif; ?>
                
                <?php if ($isEditor && $order['status'] === 'accepted'): ?>
                <button class="btn btn-outline-warning w-100 mb-2" id="btnRelease">
                    <i class="bi bi-arrow-return-left me-1"></i>放弃订单
                </button>
                <?php endif; ?>
                
                <?php if ($isAdmin): ?>
                <button class="btn btn-outline-danger w-100 mb-2" id="btnAdminCancel">
                    <i class="bi bi-x-lg me-1"></i>管理员取消
                </button>
                <?php endif; ?>
                
                <?php if (!empty($order['cancel_request_at']) && $order['cancel_request_by'] != $userId): ?>
                <hr>
                <p class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>有待处理的取消申请</p>
                <?php if ($isEditor || $isAdmin): ?>
                <button class="btn btn-success w-100 mb-2" id="btnApproveCancel">
                    <i class="bi bi-check-lg me-1"></i>同意取消
                </button>
                <?php if ($isEditor): ?>
                <button class="btn btn-outline-secondary w-100" id="btnRejectCancel">
                    <i class="bi bi-x-lg me-1"></i>拒绝取消
                </button>
                <?php endif; ?>
                <?php endif; ?>
                <?php endif; ?>
                
                <hr>
                <a href="<?= url('/orders') ?>" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-1"></i>返回列表
                </a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>订单时间线</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <small class="text-muted">创建时间</small><br>
                        <?= format_date($order['created_at']) ?>
                    </li>
                    <?php if ($order['accepted_at']): ?>
                    <li class="mb-2">
                        <small class="text-muted">接单时间</small><br>
                        <?= format_date($order['accepted_at']) ?>
                    </li>
                    <?php endif; ?>
                    <?php if ($order['started_at']): ?>
                    <li class="mb-2">
                        <small class="text-muted">开始时间</small><br>
                        <?= format_date($order['started_at']) ?>
                    </li>
                    <?php endif; ?>
                    <?php if ($order['completed_at']): ?>
                    <li class="mb-2">
                        <small class="text-muted">完成时间</small><br>
                        <?= format_date($order['completed_at']) ?>
                    </li>
                    <?php endif; ?>
                    <?php if ($order['cancelled_at']): ?>
                    <li class="mb-2">
                        <small class="text-muted">取消时间</small><br>
                        <?= format_date($order['cancelled_at']) ?>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    $('#quoteForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> 提交中...');
        
        $.post('/orders/<?= $order['id'] ?>/quote', form.serialize(), function(res) {
            if (res.success) {
                alert('报价已提交');
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>提交报价');
            }
        });
    });
    
    $('#confirmPriceForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> 处理中...');
        
        $.post('/orders/<?= $order['id'] ?>/confirm-price', form.serialize(), function(res) {
            if (res.success) {
                alert('订单已开始进行');
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>确认并支付');
            }
        });
    });
    
    $('#completeForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> 提交中...');
        
        $.post('/orders/<?= $order['id'] ?>/complete', form.serialize(), function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>提交完成');
            }
        });
    });
    
    $('#confirmCompleteForm').submit(function(e) {
        e.preventDefault();
        if (!confirm('确认订单已完成？')) return;
        
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> 处理中...');
        
        $.post('/orders/<?= $order['id'] ?>/confirm-completion', form.serialize(), function(res) {
            if (res.success) {
                alert('订单已完成');
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>确认完成');
            }
        });
    });
    
    $('#revisionForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> 提交中...');
        
        $.post('/orders/<?= $order['id'] ?>/revision', form.serialize(), function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>提交修改申请');
            }
        });
    });
    
    $('#btnCancel').click(function() {
        var reason = prompt('请输入取消原因：');
        if (reason === null) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.post('/orders/<?= $order['id'] ?>/cancel', { reason: reason }, function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false);
            }
        });
    });
    
    $('#btnRelease').click(function() {
        if (!confirm('确定要放弃这个订单吗？')) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.post('/orders/<?= $order['id'] ?>/cancel', {}, function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false);
            }
        });
    });
    
    $('#btnAdminCancel').click(function() {
        var reason = prompt('请输入取消原因：');
        if (reason === null) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.post('/orders/<?= $order['id'] ?>/cancel', { reason: reason }, function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false);
            }
        });
    });
    
    $('#btnApproveCancel').click(function() {
        if (!confirm('确定同意取消订单？')) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.post('/orders/<?= $order['id'] ?>/approve-cancel', {}, function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false);
            }
        });
    });
    
    $('#btnRejectCancel').click(function() {
        if (!confirm('确定拒绝取消申请？')) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.post('/orders/<?= $order['id'] ?>/reject-cancel', {}, function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false);
            }
        });
    });
});
</script>
