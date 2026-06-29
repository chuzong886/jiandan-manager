<?php
$title = '会员管理';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>会员管理</h4>
    <a href="<?= url('/admin/members/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>添加用户
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="level" class="form-select">
                    <option value="">全部等级</option>
                    <option value="1" <?= $level == '1' ? 'selected' : '' ?>>会员</option>
                    <option value="2" <?= $level == '2' ? 'selected' : '' ?>>高级会员</option>
                    <option value="3" <?= $level == '3' ? 'selected' : '' ?>>剪辑师</option>
                    <option value="4" <?= $level == '4' ? 'selected' : '' ?>>审核财务管理</option>
                    <option value="5" <?= $level == '5' ? 'selected' : '' ?>>总管理</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">全部状态</option>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>正常</option>
                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>未激活</option>
                    <option value="banned" <?= $status === 'banned' ? 'selected' : '' ?>>已禁用</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="搜索用户名或邮箱" value="<?= escape($search) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search me-1"></i>搜索
                </button>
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
                        <th>用户名</th>
                        <th>邮箱</th>
                        <th>等级</th>
                        <th>余额</th>
                        <th>状态</th>
                        <th>注册时间</th>
                        <th>最后登录</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">暂无用户</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($members as $member): ?>
                        <tr>
                            <td><?= $member['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-circle fs-4 me-2 text-primary"></i>
                                    <?= escape($member['username']) ?>
                                </div>
                            </td>
                            <td><?= escape($member['email']) ?></td>
                            <td>
                                <span class="badge <?= level_class($member['level']) ?>" style="<?= level_style($member['level']) ?>">
                                    <?= level_name($member['level']) ?>
                                </span>
                            </td>
                            <td><?= format_money($member['balance']) ?></td>
                            <td>
                                <?php $statusColors = ['active' => 'success', 'inactive' => 'warning', 'banned' => 'danger']; ?>
                                <span class="badge bg-<?= $statusColors[$member['status']] ?>">
                                    <?= $member['status'] === 'active' ? '正常' : ($member['status'] === 'inactive' ? '未激活' : '已禁用') ?>
                                </span>
                            </td>
                            <td><?= format_date($member['created_at'], 'Y-m-d') ?></td>
                            <td><?= $member['last_login'] ? format_date($member['last_login']) : '-' ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning btn-manage-balance" 
                                        data-user-id="<?= $member['id'] ?>"
                                        data-username="<?= escape($member['username']) ?>"
                                        data-balance="<?= format_money($member['balance']) ?>">
                                    <i class="bi bi-cash-coin"></i>
                                </button>
                                <a href="<?= url('/admin/members/' . $member['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ($member['id'] != Auth::id() && Auth::isSuperAdmin()): ?>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="<?= $member['id'] ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php if ($lastPage > 1): ?>
    <div class="card-footer">
        <nav>
            <ul class="pagination justify-content-center mb-0">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&level=<?= $level ?>&status=<?= $status ?>&search=<?= $search ?>">上一页</a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&level=<?= $level ?>&status=<?= $status ?>&search=<?= $search ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $lastPage): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&level=<?= $level ?>&status=<?= $status ?>&search=<?= $search ?>">下一页</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="balanceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-cash-coin me-2"></i>修改余额</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="balanceForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="user_id" id="modalUserId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">用户</label>
                        <input type="text" class="form-control" id="modalUsername" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">当前余额</label>
                        <div class="input-group">
                            <span class="input-group-text">¥</span>
                            <input type="text" class="form-control" id="modalBalance" readonly>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">操作类型</label>
                        <select name="operation_type" class="form-select" id="operationType" required>
                            <option value="add">增加余额</option>
                            <option value="subtract">减少余额</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">金额</label>
                        <div class="input-group">
                            <span class="input-group-text">¥</span>
                            <input type="number" step="0.01" min="0.01" class="form-control" 
                                   name="amount" id="balanceAmount" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">备注</label>
                        <textarea name="reason" class="form-control" rows="3" 
                                  placeholder="请输入修改原因" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-check-lg me-1"></i>确认修改
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.btn-manage-balance').click(function() {
        var userId = $(this).data('user-id');
        var username = $(this).data('username');
        var balance = $(this).data('balance');
        
        $('#modalUserId').val(userId);
        $('#modalUsername').val(username);
        $('#modalBalance').val(balance);
        
        new bootstrap.Modal(document.getElementById('balanceModal')).show();
    });
    
    $('#balanceForm').submit(function(e) {
        e.preventDefault();
        
        var operationType = $('#operationType').val();
        var amount = parseFloat($('#balanceAmount').val());
        var confirmMsg = operationType === 'add' 
            ? '确认增加 ¥' + amount.toFixed(2) + ' 余额？' 
            : '确认减少 ¥' + amount.toFixed(2) + ' 余额？';
        
        if (!confirm(confirmMsg)) {
            return;
        }
        
        var btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>处理中...');
        
        $.ajax({
            url: baseUrl + '/admin/users/update-balance',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    bootstrap.Modal.getInstance(document.getElementById('balanceModal')).hide();
                    location.reload();
                } else {
                    alert(res.message || '操作失败');
                }
            },
            error: function() {
                alert('请求失败');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>确认修改');
            }
        });
    });
    
    $('.btn-delete').click(function() {
        if (!confirm('确定要删除这个用户吗？此操作不可恢复！')) return;
        
        var btn = $(this);
        var userId = btn.data('id');
        
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/admin/members/' + userId + '/delete',
            type: 'POST',
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    btn.closest('tr').fadeOut();
                } else {
                    alert(res.message || '删除失败');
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
