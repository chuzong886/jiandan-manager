<?php
$title = '编辑用户';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>编辑用户</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('/admin/members/' . $member['id'] . '/edit') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">用户名</label>
                            <input type="text" class="form-control" value="<?= escape($member['username']) ?>" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">邮箱 *</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= escape($member['email']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">新密码</label>
                            <input type="password" name="password" class="form-control">
                            <small class="text-muted">留空则不修改密码</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">手机号</label>
                            <input type="text" name="phone" class="form-control" 
                                   value="<?= escape($member['phone'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">用户等级 *</label>
                            <select name="level" class="form-select" required>
                                <option value="1" <?= $member['level'] == 1 ? 'selected' : '' ?>>会员</option>
                                <option value="2" <?= $member['level'] == 2 ? 'selected' : '' ?>>高级会员</option>
                                <option value="3" <?= $member['level'] == 3 ? 'selected' : '' ?>>剪辑师</option>
                                <option value="4" <?= $member['level'] == 4 ? 'selected' : '' ?>>审核财务管理</option>
                                <option value="5" <?= $member['level'] == 5 ? 'selected' : '' ?>>总管理</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">状态</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= $member['status'] === 'active' ? 'selected' : '' ?>>正常</option>
                                <option value="inactive" <?= $member['status'] === 'inactive' ? 'selected' : '' ?>>未激活</option>
                                <option value="banned" <?= $member['status'] === 'banned' ? 'selected' : '' ?>>已禁用</option>
                            </select>
                        </div>
                    </div>
                    
                    <?php if ($member['level'] >= 3 || !empty($abilities)): ?>
                    <div class="mb-3">
                        <label class="form-label">剪辑能力</label>
                        <div class="row">
                            <?php foreach ($abilities as $ability): ?>
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input type="checkbox" name="abilities[]" value="<?= $ability['id'] ?>" 
                                           id="ability_<?= $ability['id'] ?>" class="form-check-input"
                                           <?= $ability['editor_id'] ? 'checked' : '' ?>>
                                    <label for="ability_<?= $ability['id'] ?>" class="form-check-label">
                                        <?= escape($ability['video_type_name']) ?> - <?= escape($ability['name']) ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/admin/members') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>返回
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>保存修改
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
