<div class="text-center mb-4">
    <p class="text-muted">重置密码</p>
</div>

<?php if ($error = Session::getFlash('error')): ?>
    <div class="alert alert-danger"><?= escape($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= url('/forgot-password') ?>">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    
    <div class="mb-4">
        <label class="form-label">请输入您的邮箱地址</label>
        <input type="email" name="email" class="form-control" required>
        <small class="text-muted">我们将发送密码重置链接到您的邮箱</small>
    </div>
    
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-envelope me-2"></i>发送重置链接
        </button>
    </div>
    
    <div class="text-center">
        <a href="<?= url('/login') ?>" class="text-muted small">返回登录</a>
    </div>
</form>
