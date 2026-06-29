<?php
$title = '视频类型管理';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-film me-2"></i>视频类型管理</h4>
    <?php if (Auth::level() >= 4): ?>
    <a href="<?= url('/admin/video-types/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>添加类型
    </a>
    <?php endif; ?>
</div>

<div class="row">
    <?php foreach ($videoTypes as $type): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">
                    <?= escape($type['name']) ?>
                    <span class="badge bg-<?= $type['status'] === 'active' ? 'success' : 'secondary' ?> float-end">
                        <?= $type['status'] === 'active' ? '启用' : '禁用' ?>
                    </span>
                </h5>
                <p class="card-text text-muted">
                    <?= escape(truncate($type['description'] ?? '暂无描述', 100)) ?>
                </p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <?= $type['ability_count'] ?? 0 ?> 个服务项目
                        <?php if (isset($type['min_price'])): ?>
                        | ¥<?= $type['min_price'] ?> - ¥<?= $type['max_price'] ?>
                        <?php endif; ?>
                    </small>
                    <?php if (Auth::level() >= 4): ?>
                    <div>
                        <a href="<?= url('/admin/video-types/' . $type['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger btn-delete" data-id="<?= $type['id'] ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($videoTypes)): ?>
<div class="text-center text-muted py-5">
    <i class="bi bi-film fs-1"></i>
    <p class="mt-2">暂无视频类型</p>
</div>
<?php endif; ?>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.btn-delete').click(function() {
        if (!confirm('确定要删除这个视频类型吗？')) return;
        
        var btn = $(this);
        var id = btn.data('id');
        
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/admin/video-types/' + id + '/delete',
            type: 'POST',
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    btn.closest('.col-md-4').fadeOut();
                } else {
                    alert(res.message || '删除失败');
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                alert('请求失败');
                btn.prop('disabled', false);
            }
        });
    });
});
</script>
