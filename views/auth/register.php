<?php if ($errors = Session::getFlash('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0" style="padding-left: 1.25rem;">
            <?php foreach ($errors as $error): ?>
                <li><?= escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= url('/register') ?>">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <input type="text" name="username" class="form-control" placeholder="用户名" value="<?= Session::getFlash('old')['username'] ?? '' ?>" required>
    </div>
    
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="email" class="form-control" placeholder="邮箱地址" value="<?= Session::getFlash('old')['email'] ?? '' ?>" required>
    </div>
    
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="password" class="form-control" placeholder="密码（至少6个字符）" required>
    </div>
    
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
        <input type="password" name="password_confirm" class="form-control" placeholder="确认密码" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">验证码</label>
        <div class="captcha-wrapper">
            <div class="captcha-display" id="captcha-question">加载中...</div>
            <div class="captcha-input">
                <input type="number" name="captcha" class="form-control" placeholder="答案" required>
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-person-plus"></i>注册
    </button>
    
    <div class="auth-footer">
        <span style="color: var(--gray-500);">已有账户？</span>
        <a href="<?= url('/login') ?>">立即登录</a>
    </div>
</form>
