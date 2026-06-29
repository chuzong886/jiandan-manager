<?php
$title = '用户管理';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>用户管理</h4>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">用户列表</h5>
    </div>
    <div class="card-body">
        <form method="get" class="mb-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">用户名</label>
                    <input type="text" name="username" class="form-control" 
                           value="<?= escape($_GET['username'] ?? '') ?>" placeholder="搜索用户名">
                </div>
                <div class="col-md-3">
                    <label class="form-label">用户等级</label>
                    <select name="level" class="form-select">
                        <option value="">全部</option>
                        <option value="1" <?= (isset($_GET['level']) && $_GET['level'] == 1) ? 'selected' : '' ?>>普通会员</option>
                        <option value="2" <?= (isset($_GET['level']) && $_GET['level'] == 2) ? 'selected' : '' ?>>高级会员</option>
                        <option value="3" <?= (isset($_GET['level']) && $_GET['level'] == 3) ? 'selected' : '' ?>>剪辑师</option>
                        <option value="4" <?= (isset($_GET['level']) && $_GET['level'] == 4) ? 'selected' : '' ?>>管理员</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>搜索
                    </button>
                </div>
            </div>
        </form>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>用户名</th>
                        <th>邮箱</th>
                        <th>等级</th>
                        <th>余额</th>
                        <th>注册时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">暂无用户</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= escape($user['username']) ?></td>
                            <td><?= escape($user['email']) ?></td>
                            <td>
                                <span class="badge <?= level_class($user['level']) ?>" style="<?= level_style($user['level']) ?>">
                                    <?= level_name($user['level']) ?>
                                </span>
                            </td>
                            <td><?= format_money($user['balance']) ?></td>
                            <td><?= format_date($user['created_at']) ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning btn-manage-balance" 
                                        data-user-id="<?= $user['id'] ?>"
                                        data-username="<?= escape($user['username']) ?>"
                                        data-balance="<?= format_money($user['balance']) ?>">
                                    <i class="bi bi-cash-coin"></i> 修改余额
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($lastPage > 1): ?>
        <nav aria-label="分页导航">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $lastPage; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?><?= isset($_GET['username']) ? '&username=' . urlencode($_GET['username']) : '' ?><?= isset($_GET['level']) ? '&level=' . $_GET['level'] : '' ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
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
});
</script>
