<?php
$title = '编辑视频类型';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>编辑视频类型</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('/admin/video-types/' . $videoType['id'] . '/edit') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">类型名称 *</label>
                        <input type="text" name="name" class="form-control" value="<?= $old['name'] ?? $videoType['name'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">描述</label>
                        <textarea name="description" class="form-control" rows="3"><?= $old['description'] ?? $videoType['description'] ?? '' ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">图标类名</label>
                        <input type="text" name="icon" class="form-control" value="<?= $old['icon'] ?? $videoType['icon'] ?? '' ?>" placeholder="例如: bi-camera-video">
                        <small class="text-muted">Bootstrap Icons 类名</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">排序</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= $old['sort_order'] ?? $videoType['sort_order'] ?? 0 ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">状态</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= ($old['status'] ?? $videoType['status']) === 'active' ? 'selected' : '' ?>>启用</option>
                                <option value="inactive" <?= ($old['status'] ?? $videoType['status']) === 'inactive' ? 'selected' : '' ?>>禁用</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/admin/video-types') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>返回
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>保存
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
