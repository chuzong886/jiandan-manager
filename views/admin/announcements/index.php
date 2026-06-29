<?php
$title = '公告管理';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-megaphone me-2"></i>公告管理</h4>
    <a href="<?= url('/admin/announcements/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>发布公告
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">置顶</th>
                        <th>标题</th>
                        <th style="width: 80px;">类型</th>
                        <th style="width: 80px;">状态</th>
                        <th>作者</th>
                        <th>发布时间</th>
                        <th style="width: 150px;">操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($announcements)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">暂无公告</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($announcements as $announcement): ?>
                        <tr>
                            <td class="text-center">
                                <button class="btn btn-sm btn-toggle-pin <?= $announcement['is_pinned'] ? 'text-warning' : 'text-muted' ?>" 
                                        data-id="<?= $announcement['id'] ?>" title="切换置顶">
                                    <i class="bi bi-pin-angle<?= $announcement['is_pinned'] ? '-fill' : '' ?>"></i>
                                </button>
                            </td>
                            <td>
                                <a href="<?= url('/admin/announcements/' . $announcement['id'] . '/edit') ?>">
                                    <?= escape($announcement['title']) ?>
                                </a>
                            </td>
                            <td>
                                <?php
                                $typeClass = match($announcement['type']) {
                                    'warning' => 'warning',
                                    'danger' => 'danger',
                                    'success' => 'success',
                                    default => 'info'
                                };
                                ?>
                                <span class="badge bg-<?= $typeClass ?>">
                                    <?= match($announcement['type']) {
                                        'warning' => '警告',
                                        'danger' => '重要',
                                        'success' => '好消息',
                                        default => '通知'
                                    } ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-toggle-active <?= $announcement['is_active'] ? 'btn-success' : 'btn-outline-secondary' ?>" 
                                        data-id="<?= $announcement['id'] ?>">
                                    <?= $announcement['is_active'] ? '已发布' : '已下架' ?>
                                </button>
                            </td>
                            <td><?= escape($announcement['author_name'] ?? '-') ?></td>
                            <td><?= format_date($announcement['created_at']) ?></td>
                            <td>
                                <a href="<?= url('/admin/announcements/' . $announcement['id'] . '/edit') ?>" 
                                   class="btn btn-sm btn-outline-primary" title="编辑">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger btn-delete" 
                                        data-id="<?= $announcement['id'] ?>" title="删除">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($lastPage > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/admin/announcements?page=' . ($page - 1)) ?>">上一页</a>
        </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $lastPage; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= url('/admin/announcements?page=' . $i) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        
        <?php if ($page < $lastPage): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/admin/announcements?page=' . ($page + 1)) ?>">下一页</a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>

<script>
$(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    $('.btn-toggle-pin').click(function() {
        var btn = $(this);
        var id = btn.data('id');
        
        $.post('/admin/announcements/' + id + '/toggle-pin', function(res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message);
            }
        });
    });
    
    $('.btn-toggle-active').click(function() {
        var btn = $(this);
        var id = btn.data('id');
        
        $.post('/admin/announcements/' + id + '/toggle-active', function(res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message);
            }
        });
    });
    
    $('.btn-delete').click(function() {
        if (!confirm('确定要删除这条公告吗？')) return;
        
        var btn = $(this);
        var id = btn.data('id');
        
        $.post('/admin/announcements/' + id + '/delete', function(res) {
            if (res.success) {
                btn.closest('tr').fadeOut();
            } else {
                alert(res.message);
            }
        });
    });
});
</script>
