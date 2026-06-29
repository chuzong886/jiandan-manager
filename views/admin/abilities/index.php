<?php
$title = '能力设置';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-tools me-2"></i>能力设置</h4>
    <?php if (Auth::level() >= 4): ?>
    <a href="<?= url('/admin/abilities/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>添加能力
    </a>
    <?php endif; ?>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="video_type_id" class="form-select">
                    <option value="">全部视频类型</option>
                    <?php foreach ($videoTypes as $type): ?>
                    <option value="<?= $type['id'] ?>" <?= $selectedVideoType == $type['id'] ? 'selected' : '' ?>>
                        <?= escape($type['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">筛选</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>名称</th>
                        <th>视频类型</th>
                        <th>价格</th>
                        <th>预计时间</th>
                        <th>状态</th>
                        <?php if (Auth::level() >= 4): ?>
                        <th>操作</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($abilities)): ?>
                    <tr>
                        <td colspan="<?= Auth::level() >= 4 ? 6 : 5 ?>" class="text-center text-muted py-5">暂无能力设置</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($abilities as $ability): ?>
                        <tr>
                            <td><?= escape($ability['name']) ?></td>
                            <td><?= escape($ability['video_type_name'] ?? '-') ?></td>
                            <td><?= format_money($ability['price']) ?></td>
                            <td><?= $ability['estimated_time'] ? $ability['estimated_time'] . '小时' : '-' ?></td>
                            <td>
                                <span class="badge bg-<?= $ability['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= $ability['status'] === 'active' ? '启用' : '禁用' ?>
                                </span>
                            </td>
                            <?php if (Auth::level() >= 4): ?>
                            <td>
                                <a href="<?= url('/admin/abilities/' . $ability['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="<?= $ability['id'] ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.btn-delete').click(function() {
        if (!confirm('确定要删除这个能力吗？')) return;
        
        var btn = $(this);
        var id = btn.data('id');
        
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/admin/abilities/' + id + '/delete',
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    btn.closest('tr').fadeOut();
                } else {
                    alert(res.message);
                    btn.prop('disabled', false);
                }
            },
            error: function() {
                alert('请求失败');
                btn.prop('disabled', false);
            }
        });
    });
});
</script>
