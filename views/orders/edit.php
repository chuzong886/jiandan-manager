<?php
$title = '编辑订单';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>编辑订单</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('/orders/' . $order['id'] . '/edit') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">订单标题 *</label>
                        <input type="text" name="title" class="form-control" 
                               value="<?= escape($order['title']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">订单描述</label>
                        <textarea name="description" class="form-control" rows="3"><?= escape($order['description']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">详细需求</label>
                        <textarea name="requirements" class="form-control" rows="5"><?= escape($order['requirements']) ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">开始日期 *</label>
                            <input type="date" name="start_date" class="form-control" 
                                   value="<?= escape($order['start_date']) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">建议完成时间</label>
                            <input type="date" name="suggested_deadline" class="form-control" 
                                   value="<?= escape($order['suggested_deadline'] ?? '') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">最终截止日期 *</label>
                            <input type="date" name="deadline" class="form-control" 
                                   value="<?= escape($order['deadline']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">优先级</label>
                        <select name="priority" class="form-select">
                            <option value="normal" <?= $order['priority'] === 'normal' ? 'selected' : '' ?>>普通</option>
                            <option value="urgent" <?= $order['priority'] === 'urgent' ? 'selected' : '' ?>>紧急</option>
                            <option value="very_urgent" <?= $order['priority'] === 'very_urgent' ? 'selected' : '' ?>>非常紧急</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/orders/' . $order['id']) ?>" class="btn btn-outline-secondary">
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
