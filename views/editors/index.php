<?php
$title = '剪辑师列表';
?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-3"><i class="bi bi-people me-2"></i>剪辑师列表</h4>
    </div>
</div>

<?php if (empty($editors)): ?>
<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>暂无剪辑师
</div>
<?php else: ?>
<div class="row">
    <?php foreach ($editors as $editor): ?>
    <div class="col-md-4 col-lg-3 mb-4">
        <div class="card h-100 position-relative">
            <div class="position-absolute top-0 end-0 p-2" style="z-index: 10;">
                <button type="button" class="btn btn-sm <?= in_array($editor['id'], $favorites) ? 'btn-warning' : 'btn-outline-warning' ?> favorite-btn" 
                        data-editor-id="<?= $editor['id'] ?>" title="<?= in_array($editor['id'], $favorites) ? '取消收藏' : '收藏' ?>">
                    <i class="bi <?= in_array($editor['id'], $favorites) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                </button>
            </div>
            <div class="card-body text-center">
                <?php if (!empty($editor['avatar'])): ?>
                <img src="<?= escape($editor['avatar']) ?>" class="rounded-circle mb-3" width="80" height="80" style="object-fit: cover;">
                <?php else: ?>
                <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3 text-white" style="width: 80px; height: 80px; font-size: 2rem;">
                    <?= mb_substr($editor['editor_nickname'] ?: $editor['username'], 0, 1) ?>
                </div>
                <?php endif; ?>
                
                <h5 class="card-title">
                    <?= escape($editor['editor_nickname'] ?: $editor['username']) ?>
                </h5>
                
                <?php if ($editor['editor_age']): ?>
                <p class="text-muted small mb-2"><?= $editor['editor_age'] ?>岁</p>
                <?php endif; ?>
                
                <p class="card-text small text-muted text-truncate">
                    <?= escape($editor['editor_introduction'] ?: '暂无简介') ?>
                </p>
                
                <div class="d-flex justify-content-center gap-3 small text-muted mb-3">
                    <span><i class="bi bi-briefcase me-1"></i><?= $editor['order_count'] ?>单</span>
                </div>
                
                <a href="<?= url('/editors/' . $editor['id']) ?>" class="btn btn-outline-primary btn-sm">
                    查看详情
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if ($lastPage > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/editors?page=' . ($page - 1)) ?>">上一页</a>
        </li>
        <?php endif; ?>
        
        <?php for ($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= url('/editors?page=' . $i) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        
        <?php if ($page < $lastPage): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/editors?page=' . ($page + 1)) ?>">下一页</a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>
<?php endif; ?>

<script>
$(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.favorite-btn').click(function() {
        var btn = $(this);
        var editorId = btn.data('editor-id');
        
        $.ajax({
            url: baseUrl + '/editors/' + editorId + '/favorite',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    if (res.favorited) {
                        btn.removeClass('btn-outline-warning').addClass('btn-warning');
                        btn.find('i').removeClass('bi-star').addClass('bi-star-fill');
                    } else {
                        btn.removeClass('btn-warning').addClass('btn-outline-warning');
                        btn.find('i').removeClass('bi-star-fill').addClass('bi-star');
                    }
                }
            }
        });
    });
});
</script>
