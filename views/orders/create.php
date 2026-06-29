<?php
$title = '发布订单';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>发布新订单</h5>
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

                <form method="POST" action="<?= url('/orders/create') ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <?php if (!empty($designatedEditor)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-person-check me-2"></i>
                        <strong>委托剪辑师：</strong><?= escape($designatedEditor['editor_nickname'] ?? $designatedEditor['username']) ?>
                        <input type="hidden" name="designated_editor_id" value="<?= $designatedEditor['id'] ?>">
                    </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">视频类型 *</label>
                        <select name="video_type_id" id="video_type_id" class="form-select" required>
                            <option value="">请选择视频类型</option>
                            <?php foreach ($videoTypes as $type): ?>
                            <option value="<?= $type['id'] ?>" <?= (Session::getFlash('old')['video_type_id'] ?? '') == $type['id'] ? 'selected' : '' ?>>
                                <?= escape($type['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">服务项目</label>
                        <select name="ability_id" id="ability_id" class="form-select">
                            <option value="">请先选择视频类型</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">订单标题 *</label>
                        <input type="text" name="title" class="form-control" 
                               value="<?= Session::getFlash('old')['title'] ?? '' ?>" 
                               placeholder="请输入订单标题" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">订单描述</label>
                        <textarea name="description" class="form-control" rows="3" 
                                  placeholder="请简要描述您的需求"><?= Session::getFlash('old')['description'] ?? '' ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">详细需求</label>
                        <textarea name="requirements" class="form-control" rows="5" 
                                  placeholder="请详细描述您的剪辑需求，包括风格、时长、特效等要求"><?= Session::getFlash('old')['requirements'] ?? '' ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">开始日期 *</label>
                            <input type="date" name="start_date" class="form-control" 
                                   value="<?= Session::getFlash('old')['start_date'] ?? date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">建议完成时间</label>
                            <input type="date" name="suggested_deadline" class="form-control" 
                                   value="<?= Session::getFlash('old')['suggested_deadline'] ?? '' ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">最终截止日期 *</label>
                            <input type="date" name="deadline" class="form-control" 
                                   value="<?= Session::getFlash('old')['deadline'] ?? '' ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">优先级</label>
                        <select name="priority" class="form-select">
                            <option value="normal" <?= (Session::getFlash('old')['priority'] ?? '') === 'normal' ? 'selected' : '' ?>>普通</option>
                            <option value="urgent" <?= (Session::getFlash('old')['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>紧急</option>
                            <option value="very_urgent" <?= (Session::getFlash('old')['priority'] ?? '') === 'very_urgent' ? 'selected' : '' ?>>非常紧急</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('/orders') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>返回
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>提交订单
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('#video_type_id').change(function() {
        var typeId = $(this).val();
        var abilitySelect = $('#ability_id');
        
        if (!typeId) {
            abilitySelect.html('<option value="">请先选择视频类型</option>');
            return;
        }
        
        abilitySelect.prop('disabled', true).html('<option value="">加载中...</option>');
        
        $.get(baseUrl + '/admin/abilities/get-by-video-type/' + typeId, function(res) {
            if (res.success && res.data && res.data.length > 0) {
                var options = '<option value="">请选择服务项目</option>';
                res.data.forEach(function(item) {
                    options += '<option value="' + item.id + '">' + item.name + ' - ¥' + item.price + '</option>';
                });
                abilitySelect.html(options);
            } else {
                abilitySelect.html('<option value="">暂无服务项目</option>');
            }
            abilitySelect.prop('disabled', false);
        }).fail(function() {
            abilitySelect.html('<option value="">加载失败</option>');
            abilitySelect.prop('disabled', false);
        });
    });
});
</script>
