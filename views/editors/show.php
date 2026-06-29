<?php
$title = $editor['editor_nickname'] ?: $editor['username'] . ' - 剪辑师详情';
$userLevel = Auth::level();
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <?php if (!empty($editor['avatar'])): ?>
                        <img src="<?= escape($editor['avatar']) ?>" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                        <?php else: ?>
                        <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3 text-white" style="width: 120px; height: 120px; font-size: 3rem;">
                            <?= mb_substr($editor['editor_nickname'] ?: $editor['username'], 0, 1) ?>
                        </div>
                        <?php endif; ?>
                        
                        <h4><?= escape($editor['editor_nickname'] ?: $editor['username']) ?></h4>
                        
                        <?php if ($editor['editor_age']): ?>
                        <p class="text-muted"><?= $editor['editor_age'] ?>岁</p>
                        <?php endif; ?>
                        
                        <button type="button" class="btn <?= $isFavorited ? 'btn-warning' : 'btn-outline-warning' ?> favorite-btn" 
                                data-editor-id="<?= $editor['id'] ?>">
                            <i class="bi <?= $isFavorited ? 'bi-star-fill' : 'bi-star' ?> me-1"></i>
                            <?= $isFavorited ? '已收藏' : '收藏' ?>
                        </button>
                    </div>
                    
                    <div class="col-md-8">
                        <h5 class="mb-3">能力概览</h5>
                        <?php if (!empty($abilities)): ?>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <?php foreach ($abilities as $ability): ?>
                            <span class="badge bg-primary"><?= escape($ability['name']) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <p class="text-muted">暂无能力标签</p>
                        <?php endif; ?>
                        
                        <h5 class="mb-3">自我介绍</h5>
                        <p><?= nl2br(escape($editor['editor_introduction'] ?: '暂无介绍')) ?></p>
                        
                        <?php if ($editor['editor_portfolio']): ?>
                        <h5 class="mb-3">样片链接</h5>
                        <a href="<?= escape($editor['editor_portfolio']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-play-circle me-1"></i>查看样片
                        </a>
                        <?php endif; ?>
                        
                        <hr class="my-4">
                        
                        <div class="row text-center">
                            <div class="col-12">
                                <div class="fs-4 fw-bold text-primary"><?= $editor['order_count'] ?></div>
                                <small class="text-muted">完成订单</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>委托剪辑师</h5>
            </div>
            <div class="card-body">
                <?php if ($userLevel >= 2): ?>
                <p class="text-muted">想要委托这位剪辑师？立即发起订单吧！</p>
                <a href="<?= url('/orders/create?editor=' . $editor['id']) ?>" class="btn btn-primary w-100">
                    <i class="bi bi-plus-circle me-1"></i>发起订单
                </a>
                <?php else: ?>
                <p class="text-muted">成为高级会员后便能委托TA了</p>
                <a href="<?= url('/premium') ?>" class="btn btn-warning w-100">
                    <i class="bi bi-star-fill me-1"></i>开通高级会员
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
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
                        btn.html('<i class="bi bi-star-fill me-1"></i>已收藏');
                    } else {
                        btn.removeClass('btn-warning').addClass('btn-outline-warning');
                        btn.find('i').removeClass('bi-star-fill').addClass('bi-star');
                        btn.html('<i class="bi bi-star me-1"></i>收藏');
                    }
                }
            }
        });
    });
});
</script>
