<?php
$title = '新建工单';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>新建工单</h5>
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

                <form method="POST" action="<?= url('/tickets/create') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">主题 *</label>
                        <input type="text" name="subject" class="form-control" 
                               value="<?= Session::getFlash('old')['subject'] ?? '' ?>" 
                               placeholder="请输入工单主题" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">分类 *</label>
                            <select name="category" class="form-select" required>
                                <option value="">请选择分类</option>
                                <option value="account" <?= (Session::getFlash('old')['category'] ?? '') === 'account' ? 'selected' : '' ?>>账户问题</option>
                                <option value="payment" <?= (Session::getFlash('old')['category'] ?? '') === 'payment' ? 'selected' : '' ?>>支付问题</option>
                                <option value="order" <?= (Session::getFlash('old')['category'] ?? '') === 'order' ? 'selected' : '' ?>>订单问题</option>
                                <option value="technical" <?= (Session::getFlash('old')['category'] ?? '') === 'technical' ? 'selected' : '' ?>>技术支持</option>
                                <option value="other" <?= (Session::getFlash('old')['category'] ?? '') === 'other' ? 'selected' : '' ?>>其他</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">优先级 *</label>
                            <select name="priority" class="form-select" required>
                                <option value="">请选择优先级</option>
                                <option value="low" <?= (Session::getFlash('old')['priority'] ?? '') === 'low' ? 'selected' : '' ?>>低</option>
                                <option value="medium" <?= (Session::getFlash('old')['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>中</option>
                                <option value="high" <?= (Session::getFlash('old')['priority'] ?? '') === 'high' ? 'selected' : '' ?>>高</option>
                                <option value="urgent" <?= (Session::getFlash('old')['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>紧急</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">详细描述 *</label>
                        <textarea name="content" class="form-control" rows="8" 
                                  placeholder="请详细描述您的问题，我们会尽快为您处理..." required><?= Session::getFlash('old')['content'] ?? '' ?></textarea>
                        <div class="form-text">请尽可能详细地描述您的问题，以便我们更好地帮助您。</div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/tickets') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>返回
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>提交工单
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>