<?php
$title = '工单详情 - ' . $ticket['ticket_no'];

$canReply = ($ticket['user_id'] == $userId || $ticket['assigned_to'] == $userId || $userLevel >= 4);
$canManage = ($userLevel >= 3);
$isAdmin = ($userLevel >= 4);

function ticket_status_name($status) {
    $statuses = [
        'open' => '待处理',
        'in_progress' => '处理中',
        'closed' => '已关闭'
    ];
    return $statuses[$status] ?? '未知';
}

function ticket_status_class($status) {
    $classes = [
        'open' => 'warning',
        'in_progress' => 'primary',
        'closed' => 'success'
    ];
    return $classes[$status] ?? 'secondary';
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0"><i class="bi bi-ticket-detailed me-2"></i>工单详情</h4>
        <small class="text-muted">工单号: <code><?= escape($ticket['ticket_no']) ?></code></small>
    </div>
    <div>
        <?php if ($ticket['status'] !== 'closed' && $canReply): ?>
        <button class="btn btn-outline-warning me-2" id="closeTicketBtn">
            <i class="bi bi-x-lg me-1"></i>关闭工单
        </button>
        <?php endif; ?>
        
        <?php if ($ticket['status'] === 'closed' && $canReply): ?>
        <button class="btn btn-outline-success me-2" id="reopenTicketBtn">
            <i class="bi bi-arrow-counterclockwise me-1"></i>重新打开
        </button>
        <?php endif; ?>
        
        <?php if ($isAdmin): ?>
        <button class="btn btn-outline-danger me-2" id="deleteTicketBtn">
            <i class="bi bi-trash me-1"></i>删除
        </button>
        <?php endif; ?>
        
        <a href="<?= url('/tickets') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>返回
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-chat-dots me-2"></i>工单信息
                    <span class="badge bg-<?= ticket_status_class($ticket['status']) ?> ms-2">
                        <?= ticket_status_name($ticket['status']) ?>
                    </span>
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h5><?= escape($ticket['subject']) ?></h5>
                    <div class="text-muted small mb-3">
                        <i class="bi bi-person me-1"></i><?= escape($ticket['user_name']) ?>
                        <span class="mx-2">|</span>
                        <i class="bi bi-clock me-1"></i><?= format_date($ticket['created_at']) ?>
                    </div>
                    <div class="bg-light p-3 rounded">
                        <?= nl2br(escape($ticket['content'])) ?>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <small class="text-muted">分类</small>
                        <div>
                            <?php
                            $categoryLabels = [
                                'account' => '账户问题',
                                'payment' => '支付问题',
                                'order' => '订单问题',
                                'technical' => '技术支持',
                                'other' => '其他'
                            ];
                            echo $categoryLabels[$ticket['category']] ?? $ticket['category'];
                            ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">优先级</small>
                        <div>
                            <?php
                            $priorityLabels = ['low' => '低', 'medium' => '中', 'high' => '高', 'urgent' => '紧急'];
                            $priorityColors = ['low' => 'secondary', 'medium' => 'info', 'high' => 'warning', 'urgent' => 'danger'];
                            ?>
                            <span class="badge bg-<?= $priorityColors[$ticket['priority']] ?>">
                                <?= $priorityLabels[$ticket['priority']] ?? $ticket['priority'] ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">处理人</small>
                        <div><?= $ticket['assigned_to_name'] ?: '未分配' ?></div>
                    </div>
                </div>
                
                <?php if ($ticket['closed_at']): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    工单已于 <?= format_date($ticket['closed_at']) ?> 关闭
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-chat-left-text me-2"></i>回复记录</h5>
            </div>
            <div class="card-body">
                <?php if (empty($replies)): ?>
                <p class="text-muted text-center py-3">暂无回复</p>
                <?php else: ?>
                <?php foreach ($replies as $reply): ?>
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong><?= escape($reply['user_name']) ?></strong>
                            <span class="badge <?= level_class($reply['user_level']) ?> ms-1" style="<?= level_style($reply['user_level']) ?>">
                                <?= level_name($reply['user_level']) ?>
                            </span>
                            <?php if ($reply['is_internal']): ?>
                            <span class="badge bg-secondary ms-1">内部</span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted"><?= format_date($reply['created_at']) ?></small>
                    </div>
                    <div class="mt-2 <?= $reply['is_internal'] ? 'bg-light p-2 rounded' : '' ?>">
                        <?= nl2br(escape($reply['content'])) ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if ($canReply && $ticket['status'] !== 'closed'): ?>
                <form id="replyForm" class="mt-4">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">回复内容</label>
                        <textarea name="content" class="form-control" rows="4" 
                                  placeholder="请输入您的回复..." required></textarea>
                    </div>
                    <?php if ($canManage): ?>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" name="is_internal" id="isInternal" value="1">
                        <label class="form-check-label" for="isInternal">
                            内部回复（仅管理员和剪辑师可见）
                        </label>
                    </div>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>发送回复
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <?php if ($canManage): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person-gear me-2"></i>分配处理人</h5>
            </div>
            <div class="card-body">
                <form id="assignForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">选择处理人</label>
                        <select name="assigned_to" class="form-select" id="assignedTo">
                            <option value="">未分配</option>
                            <?php foreach ($editors as $editor): ?>
                            <option value="<?= $editor['id'] ?>" <?= $ticket['assigned_to'] == $editor['id'] ? 'selected' : '' ?>>
                                <?= escape($editor['username']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-person-plus me-1"></i>分配
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>工单信息</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td class="text-muted" width="120">工单号</td>
                        <td><code><?= escape($ticket['ticket_no']) ?></code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">状态</td>
                        <td>
                            <span class="badge bg-<?= ticket_status_class($ticket['status']) ?>">
                                <?= ticket_status_name($ticket['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">创建人</td>
                        <td><?= escape($ticket['user_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">创建时间</td>
                        <td><?= format_date($ticket['created_at']) ?></td>
                    </tr>
                    <?php if ($ticket['assigned_to_name']): ?>
                    <tr>
                        <td class="text-muted">处理人</td>
                        <td><?= escape($ticket['assigned_to_name']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($ticket['closed_at']): ?>
                    <tr>
                        <td class="text-muted">关闭时间</td>
                        <td><?= format_date($ticket['closed_at']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    var ticketId = <?= $ticket['id'] ?>;
    
    <?php if ($canManage): ?>
    $('#assignForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>分配中...');
        
        $.ajax({
            url: baseUrl + '/tickets/' + ticketId + '/assign',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: form.serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message || '分配失败');
                    btn.prop('disabled', false).html('<i class="bi bi-person-plus me-1"></i>分配');
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText));
                btn.prop('disabled', false).html('<i class="bi bi-person-plus me-1"></i>分配');
            }
        });
    });
    <?php endif; ?>
    
    $('#replyForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>发送中...');
        
        $.ajax({
            url: baseUrl + '/tickets/' + ticketId + '/reply',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: form.serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message || '发送失败');
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>发送回复');
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText));
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>发送回复');
            }
        });
    });
    
    $('#closeTicketBtn').click(function() {
        if (!confirm('确定要关闭此工单吗？')) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/tickets/' + ticketId + '/close',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message || '操作失败');
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText));
                btn.prop('disabled', false);
            }
        });
    });
    
    $('#reopenTicketBtn').click(function() {
        if (!confirm('确定要重新打开此工单吗？')) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/tickets/' + ticketId + '/reopen',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message || '操作失败');
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText));
                btn.prop('disabled', false);
            }
        });
    });
    
    <?php if ($isAdmin): ?>
    $('#deleteTicketBtn').click(function() {
        if (!confirm('确定要删除此工单吗？此操作不可恢复！')) return;
        
        var btn = $(this);
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/tickets/' + ticketId + '/delete',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    window.location.href = baseUrl + '/tickets';
                } else {
                    alert(res.message || '删除失败');
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText));
                btn.prop('disabled', false);
            }
        });
    });
    <?php endif; ?>
});
</script>