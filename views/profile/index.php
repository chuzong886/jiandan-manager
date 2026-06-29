<?php
$title = '个人资料';
?>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>基本信息</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('/profile') ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">用户名</label>
                        <input type="text" class="form-control" value="<?= escape($user['username']) ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">邮箱</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= escape($user['email']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">手机号</label>
                        <input type="text" name="phone" class="form-control" 
                               value="<?= escape($user['phone'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">用户等级</label>
                        <div>
                            <span class="badge <?= level_class($user['level']) ?> fs-6" style="<?= level_style($user['level']) ?>">
                                <?= level_name($user['level']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>保存修改
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-key me-2"></i>修改密码</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('/profile/password') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">当前密码</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">新密码</label>
                        <input type="password" name="new_password" class="form-control" required>
                        <small class="text-muted">至少6个字符</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">确认新密码</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>修改密码
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if ($user['level'] == 3): ?>
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>剪辑师面板</h5>
            </div>
            <div class="card-body">
                <form id="editorProfileForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">剪辑师昵称</label>
                        <input type="text" name="editor_nickname" class="form-control" 
                               value="<?= escape($user['editor_nickname'] ?? '') ?>" 
                               placeholder="在剪辑师列表显示的昵称">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">年龄</label>
                        <input type="number" name="editor_age" class="form-control" 
                               value="<?= $user['editor_age'] ?? '' ?>" min="1" max="150"
                               placeholder="您的年龄">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">自我介绍</label>
                        <textarea name="editor_introduction" class="form-control" rows="4" 
                                  placeholder="介绍一下自己，让客户更了解您"><?= escape($user['editor_introduction'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">样片链接</label>
                        <input type="text" name="editor_portfolio" class="form-control" 
                               value="<?= escape($user['editor_portfolio'] ?? '') ?>"
                               placeholder="您的作品展示链接">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>保存剪辑师资料
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-tools me-2"></i>能力标签</h5>
            </div>
            <div class="card-body">
                <form id="abilitiesForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <p class="text-muted mb-3">选择您擅长的能力标签，客户可以按能力筛选剪辑师</p>
                    
                    <?php 
                    $editorAbilityIds = array_column($editorAbilities ?? [], 'id');
                    ?>
                    
                    <?php if (empty($abilities)): ?>
                    <p class="text-muted">暂无能力标签可选</p>
                    <?php else: ?>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php foreach ($abilities as $ability): ?>
                        <div class="form-check form-check-inline">
                            <input type="checkbox" name="abilities[]" value="<?= $ability['id'] ?>" 
                                   class="form-check-input" id="ability_<?= $ability['id'] ?>"
                                   <?= in_array($ability['id'], $editorAbilityIds) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="ability_<?= $ability['id'] ?>">
                                <?= escape($ability['name']) ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>保存能力标签
                    </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>最近订单</h5>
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
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">暂无订单</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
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
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($user['level'] == 3): ?>
<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('#editorProfileForm').submit(function(e) {
        e.preventDefault();
        
        var btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>保存中...');
        
        $.ajax({
            url: baseUrl + '/profile/editor',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message || '保存失败');
                }
            },
            error: function() {
                alert('请求失败');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>保存剪辑师资料');
            }
        });
    });
    
    $('#abilitiesForm').submit(function(e) {
        e.preventDefault();
        
        var btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>保存中...');
        
        $.ajax({
            url: baseUrl + '/profile/abilities',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                } else {
                    alert(res.message || '保存失败');
                }
            },
            error: function() {
                alert('请求失败');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>保存能力标签');
            }
        });
    });
});
</script>
<?php endif; ?>
