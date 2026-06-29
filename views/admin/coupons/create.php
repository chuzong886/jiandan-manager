<?php
$title = '添加优惠券';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-ticket-perforated me-2"></i>添加优惠券</h5>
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

                <form method="POST" action="<?= url('/admin/coupons/create') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">优惠券代码</label>
                        <input type="text" name="code" class="form-control" 
                               value="<?= Session::getFlash('old')['code'] ?? '' ?>" 
                               placeholder="留空自动生成">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">名称 *</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?= Session::getFlash('old')['name'] ?? '' ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">类型 *</label>
                            <select name="type" class="form-select" required>
                                <option value="fixed">固定金额</option>
                                <option value="percent" <?= (Session::getFlash('old')['type'] ?? '') === 'percent' ? 'selected' : '' ?>>百分比</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">优惠值 *</label>
                            <input type="number" name="value" class="form-control" step="0.01" 
                                   value="<?= Session::getFlash('old')['value'] ?? '' ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">最低消费</label>
                            <input type="number" name="min_amount" class="form-control" step="0.01" 
                                   value="<?= Session::getFlash('old')['min_amount'] ?? '0' ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">最大优惠（百分比类型）</label>
                            <input type="number" name="max_discount" class="form-control" step="0.01" 
                                   value="<?= Session::getFlash('old')['max_discount'] ?? '' ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">使用次数限制</label>
                            <input type="number" name="usage_limit" class="form-control" 
                                   value="<?= Session::getFlash('old')['usage_limit'] ?? '' ?>" placeholder="留空不限">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">每人限用次数</label>
                            <input type="number" name="user_limit" class="form-control" 
                                   value="<?= Session::getFlash('old')['user_limit'] ?? '1' ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">生效时间</label>
                            <input type="datetime-local" name="start_at" class="form-control" 
                                   value="<?= Session::getFlash('old')['start_at'] ?? '' ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">过期时间</label>
                            <input type="datetime-local" name="expire_at" class="form-control" 
                                   value="<?= Session::getFlash('old')['expire_at'] ?? '' ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">状态</label>
                        <select name="status" class="form-select">
                            <option value="active">启用</option>
                            <option value="inactive">禁用</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/admin/coupons') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>返回
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>添加优惠券
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
