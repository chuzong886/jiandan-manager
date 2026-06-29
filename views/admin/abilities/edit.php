<?php
$title = '编辑能力';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>编辑能力</h5>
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

                <form method="POST" action="<?= url('/admin/abilities/' . $ability['id'] . '/edit') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">视频类型 *</label>
                        <select name="video_type_id" class="form-select" required>
                            <option value="">请选择视频类型</option>
                            <?php foreach ($videoTypes as $type): ?>
                            <option value="<?= $type['id'] ?>" <?= ($old['video_type_id'] ?? $ability['video_type_id']) == $type['id'] ? 'selected' : '' ?>>
                                <?= escape($type['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">能力名称 *</label>
                        <input type="text" name="name" class="form-control" value="<?= $old['name'] ?? $ability['name'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">描述</label>
                        <textarea name="description" class="form-control" rows="3"><?= $old['description'] ?? $ability['description'] ?? '' ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">价格 (元) *</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= $old['price'] ?? $ability['price'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">预计时间 (小时)</label>
                            <input type="number" name="estimated_time" class="form-control" min="0" value="<?= $old['estimated_time'] ?? $ability['estimated_time'] ?? '' ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">状态</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= ($old['status'] ?? $ability['status']) === 'active' ? 'selected' : '' ?>>启用</option>
                            <option value="inactive" <?= ($old['status'] ?? $ability['status']) === 'inactive' ? 'selected' : '' ?>>禁用</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/admin/abilities') ?>" class="btn btn-outline-secondary">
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
