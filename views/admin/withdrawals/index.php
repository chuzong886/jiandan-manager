<?php
$title = '提现审核管理';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-cash-stack me-2"></i>提现审核管理</h4>
    <div>
        <a href="<?= url('/admin/withdrawals') ?>" class="btn btn-outline-primary <?= empty($status) ? 'active' : '' ?>">全部</a>
        <a href="<?= url('/admin/withdrawals?status=pending') ?>" class="btn btn-outline-warning <?= $status === 'pending' ? 'active' : '' ?>">待审核</a>
        <a href="<?= url('/admin/withdrawals?status=approved') ?>" class="btn btn-outline-success <?= $status === 'approved' ? 'active' : '' ?>">已批准</a>
        <a href="<?= url('/admin/withdrawals?status=rejected') ?>" class="btn btn-outline-danger <?= $status === 'rejected' ? 'active' : '' ?>">已拒绝</a>
    </div>
</div>

<?php if (empty($withdrawals)): ?>
<div class="text-center text-muted py-5">
    <i class="bi bi-inbox display-4"></i>
    <p class="mt-3">暂无提现申请</p>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>申请人</th>
                        <th>金额</th>
                        <th>提现方式</th>
                        <th>账户信息</th>
                        <th>申请时间</th>
                        <th>状态</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($withdrawals as $w): ?>
                    <tr>
                        <td><?= $w['id'] ?></td>
                        <td>
                            <?= escape($w['username']) ?><br>
                            <small class="text-muted"><?= escape($w['email']) ?></small>
                        </td>
                        <td class="fw-bold text-warning"><?= format_money($w['amount']) ?></td>
                        <td>
                            <?php if ($w['bank_account']): ?>
                            <i class="bi bi-credit-card me-1"></i>银行卡
                            <?php elseif ($w['alipay_account']): ?>
                            <i class="bi bi-alipay me-1"></i>支付宝
                            <?php elseif ($w['wechat_account']): ?>
                            <i class="bi bi-wechat me-1"></i>微信
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($w['bank_account']): ?>
                            <small>
                                <?= escape($w['bank_name']) ?><br>
                                <?= escape($w['bank_account']) ?><br>
                                持卡人: <?= escape($w['bank_holder']) ?>
                            </small>
                            <?php elseif ($w['alipay_account']): ?>
                            <small><?= escape($w['alipay_account']) ?></small>
                            <?php elseif ($w['wechat_account']): ?>
                            <small><?= escape($w['wechat_account']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= format_date($w['created_at']) ?></td>
                        <td>
                            <?php if ($w['status'] === 'pending'): ?>
                            <span class="badge bg-warning">待审核</span>
                            <?php elseif ($w['status'] === 'approved'): ?>
                            <span class="badge bg-success">已批准</span>
                            <br><small class="text-muted"><?= format_date($w['approved_at']) ?></small>
                            <?php else: ?>
                            <span class="badge bg-danger">已拒绝</span>
                            <?php if ($w['reject_reason']): ?>
                            <br><small class="text-danger"><?= escape($w['reject_reason']) ?></small>
                            <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($w['status'] === 'pending'): ?>
                            <button class="btn btn-sm btn-success btn-approve" data-id="<?= $w['id'] ?>">
                                <i class="bi bi-check-lg"></i> 批准
                            </button>
                            <button class="btn btn-sm btn-danger btn-reject" data-id="<?= $w['id'] ?>">
                                <i class="bi bi-x-lg"></i> 拒绝
                            </button>
                            <?php else: ?>
                            <span class="text-muted">已处理</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">拒绝提现申请</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" id="rejectId">
                    <div class="mb-3">
                        <label class="form-label">拒绝原因</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="请输入拒绝原因（可选）"></textarea>
                    </div>
                </form>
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
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.btn-approve').click(function() {
        if (!confirm('确定要批准这个提现申请吗？')) return;
        
        var btn = $(this);
        var id = btn.data('id');
        
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/admin/withdrawals/' + id + '/approve',
            type: 'POST',
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message || '操作失败');
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseJSON ? xhr.responseJSON.message : '未知错误'));
                btn.prop('disabled', false);
            }
        });
    });
    
    $('.btn-reject').click(function() {
        var id = $(this).data('id');
        $('#rejectId').val(id);
        $('#rejectModal').modal('show');
    });
    
    $('#confirmReject').click(function() {
        var btn = $(this);
        var id = $('#rejectId').val();
        var reason = $('textarea[name="reason"]').val();
        
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/admin/withdrawals/' + id + '/reject',
            type: 'POST',
            data: { 
                csrf_token: '<?= csrf_token() ?>',
                reason: reason
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message || '操作失败');
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseJSON ? xhr.responseJSON.message : '未知错误'));
                btn.prop('disabled', false);
            }
        });
    });
});
</script>
