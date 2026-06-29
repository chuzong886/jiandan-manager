<div class="text-center mb-4">
    <p class="text-muted">设置新密码</p>
</div>

<?php if ($error = Session::getFlash('error')): ?>
    <div class="alert alert-danger"><?= escape($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= url('/reset-password') ?>">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="token" value="<?= escape($token) ?>">
    
    <div class="mb-3">
        <label class="form-label">邮箱</label>
        <input type="email" class="form-control" value="<?= escape($email) ?>" disabled>
    </div>
    
    <div class="mb-3">
        <label class="form-label">新密码</label>
        <input type="password" name="password" class="form-control" required>
        <small class="text-muted">至少6个字符</small>
    </div>
    
    <div class="mb-3">
        <label class="form-label">确认新密码</label>
        <input type="password" name="password_confirm" class="form-control" required>
    </div>
    
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-key me-2"></i>重置密码
        </button>
    </div>
</form>
