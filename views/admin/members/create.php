<?php
$title = '添加用户';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>添加用户</h5>
            </div>
            <div class="card-body">
                <?php if ($errors = Session::getFlash('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('/admin/members/create') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">用户名 *</label>
                        <input type="text" name="username" class="form-control" 
                               value="<?= Session::getFlash('old')['username'] ?? '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">邮箱 *</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= Session::getFlash('old')['email'] ?? '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">密码 *</label>
                        <input type="password" name="password" class="form-control" required>
                        <small class="text-muted">至少6个字符</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">手机号</label>
                        <input type="text" name="phone" class="form-control" 
                               value="<?= Session::getFlash('old')['phone'] ?? '' ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">用户等级 *</label>
                        <select name="level" class="form-select" required>
                            <option value="1" <?= (Session::getFlash('old')['level'] ?? '') == '1' ? 'selected' : '' ?>>会员</option>
                            <option value="2" <?= (Session::getFlash('old')['level'] ?? '') == '2' ? 'selected' : '' ?>>高级会员</option>
                            <option value="3" <?= (Session::getFlash('old')['level'] ?? '') == '3' ? 'selected' : '' ?>>剪辑师</option>
                            <option value="4" <?= (Session::getFlash('old')['level'] ?? '') == '4' ? 'selected' : '' ?>>审核财务管理</option>
                            <option value="5" <?= (Session::getFlash('old')['level'] ?? '') == '5' ? 'selected' : '' ?>>总管理</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">状态</label>
                        <select name="status" class="form-select">
                            <option value="active">正常</option>
                            <option value="inactive">未激活</option>
                            <option value="banned">已禁用</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/admin/members') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>返回
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>添加用户
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
