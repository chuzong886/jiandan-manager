<?php
$title = '编辑公告';
$errors = Session::getFlash('errors');
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>编辑公告</h5>
            </div>
            <div class="card-body">
                <form method="post" action="<?= url('/admin/announcements/' . $announcement['id'] . '/edit') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">标题 <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" 
                               value="<?= escape($announcement['title']) ?>" required>
                        <?php if (isset($errors['title'])): ?>
                        <div class="invalid-feedback"><?= $errors['title'] ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">类型</label>
                        <select name="type" class="form-select">
                            <option value="info" <?= $announcement['type'] === 'info' ? 'selected' : '' ?>>通知</option>
                            <option value="warning" <?= $announcement['type'] === 'warning' ? 'selected' : '' ?>>警告</option>
                            <option value="danger" <?= $announcement['type'] === 'danger' ? 'selected' : '' ?>>重要</option>
                            <option value="success" <?= $announcement['type'] === 'success' ? 'selected' : '' ?>>好消息</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">可见范围</label>
                        <select name="visible_to" class="form-select">
                            <option value="all" <?= ($announcement['visible_to'] ?? 'all') === 'all' ? 'selected' : '' ?>>所有人</option>
                            <option value="member" <?= ($announcement['visible_to'] ?? '') === 'member' ? 'selected' : '' ?>>仅会员可见</option>
                            <option value="premium" <?= ($announcement['visible_to'] ?? '') === 'premium' ? 'selected' : '' ?>>仅高级会员可见</option>
                            <option value="editor" <?= ($announcement['visible_to'] ?? '') === 'editor' ? 'selected' : '' ?>>仅剪辑师可见</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">内容 <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" 
                                  rows="8" required><?= escape($announcement['content']) ?></textarea>
                        <?php if (isset($errors['content'])): ?>
                        <div class="invalid-feedback"><?= $errors['content'] ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">生效时间</label>
                            <input type="datetime-local" name="start_at" class="form-control" 
                                   value="<?= $announcement['start_at'] ? date('Y-m-d\TH:i', strtotime($announcement['start_at'])) : '' ?>">
                            <small class="text-muted">留空则立即生效</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">失效时间</label>
                            <input type="datetime-local" name="end_at" class="form-control" 
                                   value="<?= $announcement['end_at'] ? date('Y-m-d\TH:i', strtotime($announcement['end_at'])) : '' ?>">
                            <small class="text-muted">留空则永久有效</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_pinned" value="1" class="form-check-input" 
                                   id="isPinned" <?= $announcement['is_pinned'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="isPinned">置顶显示</label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/admin/announcements') ?>" class="btn btn-outline-secondary">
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
