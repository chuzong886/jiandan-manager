<?php
$title = '提现管理';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cash-stack me-2"></i>提现管理</h4>
    <div>
        <a href="<?= url('/admin/finance') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>返回
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">状态</label>
                <select name="status" class="form-select">
                    <option value="">全部</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>待审核</option>
                    <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>已批准</option>
                    <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>已拒绝</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-1"></i>筛选
                </button>
                <a href="<?= url('/admin/finance/withdrawals') ?>" class="btn btn-outline-secondary">重置</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>用户</th>
                        <th>金额</th>
                        <th>收款方式</th>
                        <th>收款账号</th>
                        <th>状态</th>
                        <th>申请时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($withdrawals)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">暂无提现记录</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($withdrawals as $withdrawal): ?>
                        <tr>
                            <td><?= $withdrawal['id'] ?></td>
                            <td>
                                <?= escape($withdrawal['username']) ?>
                                <small class="text-muted">(ID: <?= $withdrawal['user_id'] ?>)</small>
                            </td>
                            <td class="text-danger fw-bold">-<?= format_money($withdrawal['amount']) ?></td>
                            <td><?= escape($withdrawal['method'] ?? '-') ?></td>
                            <td>
                                <code><?= escape($withdrawal['account'] ?? '-') ?></code>
                            </td>
                            <td>
                                <?php if ($withdrawal['status'] === 'pending'): ?>
                                <span class="badge bg-warning">待审核</span>
                                <?php elseif ($withdrawal['status'] === 'approved'): ?>
                                <span class="badge bg-success">已批准</span>
                                <?php else: ?>
                                <span class="badge bg-danger">已拒绝</span>
                                <?php endif; ?>
                            </td>
                            <td><?= format_date($withdrawal['created_at']) ?></td>
                            <td>
                                <?php if ($withdrawal['status'] === 'pending'): ?>
                                <button class="btn btn-sm btn-success btn-approve" data-id="<?= $withdrawal['id'] ?>">
                                    批准
                                </button>
                                <button class="btn btn-sm btn-danger btn-reject" data-id="<?= $withdrawal['id'] ?>">
                                    拒绝
                                </button>
                                <?php elseif ($withdrawal['status'] === 'rejected'): ?>
                                <small class="text-muted"><?= escape($withdrawal['reject_reason'] ?? '') ?></small>
                                <?php else: ?>
                                <small class="text-muted"><?= format_date($withdrawal['approved_at']) ?></small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($lastPage > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/admin/finance/withdrawals?page=' . ($page - 1) . '&status=' . $status) ?>">上一页</a>
        </li>
        <?php endif; ?>
        
        <?php for ($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= url('/admin/finance/withdrawals?page=' . $i . '&status=' . $status) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        
        <?php if ($page < $lastPage): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/admin/finance/withdrawals?page=' . ($page + 1) . '&status=' . $status) ?>">下一页</a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>

<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">拒绝提现</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="rejectId">
                <div class="mb-3">
                    <label class="form-label">拒绝原因</label>
                    <textarea id="rejectReason" class="form-control" rows="3" placeholder="请输入拒绝原因"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                <button type="button" class="btn btn-danger" id="confirmReject">确认拒绝</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $('.btn-approve').click(function() {
        if (!confirm('确定要批准这个提现申请吗？')) return;
        
        var id = $(this).data('id');
        
        $.post('/admin/finance/withdrawals/' + id + '/approve', {action: 'approve'}, function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
            }
        });
    });
    
    $('.btn-reject').click(function() {
        var id = $(this).data('id');
        $('#rejectId').val(id);
        $('#rejectReason').val('');
        $('#rejectModal').modal('show');
    });
    
    $('#confirmReject').click(function() {
        var id = $('#rejectId').val();
        var reason = $('#rejectReason').val();
        
        $.post('/admin/finance/withdrawals/' + id + '/approve', {action: 'reject', reason: reason}, function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
            }
        });
    });
});
</script>
