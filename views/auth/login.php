<?php if ($error = Session::getFlash('error')): ?>
    <div class="alert alert-danger"><?= escape($error) ?></div>
<?php endif; ?>

<?php if ($success = Session::getFlash('success')): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<form method="POST" action="<?= url('/login') ?>">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <input type="text" name="username" class="form-control" placeholder="用户名 / 邮箱" value="<?= Session::getFlash('old')['username'] ?? '' ?>" required autofocus>
    </div>
    
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="password" class="form-control" placeholder="密码" required>
    </div>
    
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-box-arrow-in-right"></i>登录
    </button>
    
    <div class="auth-footer">
        <a href="<?= url('/forgot-password') ?>">忘记密码？</a>
        <span class="auth-divider"></span>
        <a href="<?= url('/register') ?>">注册账户</a>
    </div>
</form>
