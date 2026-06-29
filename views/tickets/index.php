<?php
$title = '工单列表';

function ticket_status_name($status) {
    $statuses = [
        'open' => '待处理',
        'in_progress' => '处理中',
        'closed' => '已关闭'
    ];
    return $statuses[$status] ?? '未知';
}

function ticket_status_class($status) {
    $classes = [
        'open' => 'warning',
        'in_progress' => 'primary',
        'closed' => 'success'
    ];
    return $classes[$status] ?? 'secondary';
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-ticket-detailed me-2"></i>工单列表</h4>
    <div>
        <?php if ($userLevel < 3): ?>
        <a href="<?= url('/tickets/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>新建工单
        </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($userLevel >= 4): ?>
<div class="mb-3">
    <div class="btn-group" role="group">
        <a href="<?= url('/tickets') ?>" class="btn btn-outline-primary <?= $status === '' ? 'active' : '' ?>">全部</a>
        <a href="<?= url('/tickets?status=open') ?>" class="btn btn-outline-primary <?= $status === 'open' ? 'active' : '' ?>">待处理</a>
        <a href="<?= url('/tickets?status=in_progress') ?>" class="btn btn-outline-primary <?= $status === 'in_progress' ? 'active' : '' ?>">处理中</a>
        <a href="<?= url('/tickets?status=closed') ?>" class="btn btn-outline-primary <?= $status === 'closed' ? 'active' : '' ?>">已关闭</a>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($tickets)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox fs-1"></i>
            <p class="mt-3">暂无工单</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>工单号</th>
                        <th>主题</th>
                        <th>分类</th>
                        <th>优先级</th>
                        <th>状态</th>
                        <th>创建时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><code><?= escape($ticket['ticket_no']) ?></code></td>
                        <td><?= escape($ticket['subject']) ?></td>
                        <td>
                            <?php
                            $categoryLabels = [
                                'account' => '账户问题',
                                'payment' => '支付问题',
                                'order' => '订单问题',
                                'technical' => '技术支持',
                                'other' => '其他'
                            ];
                            echo $categoryLabels[$ticket['category']] ?? $ticket['category'];
                            ?>
                        </td>
                        <td>
                            <?php
                            $priorityLabels = ['low' => '低', 'medium' => '中', 'high' => '高', 'urgent' => '紧急'];
                            $priorityColors = ['low' => 'secondary', 'medium' => 'info', 'high' => 'warning', 'urgent' => 'danger'];
                            ?>
                            <span class="badge bg-<?= $priorityColors[$ticket['priority']] ?>">
                                <?= $priorityLabels[$ticket['priority']] ?? $ticket['priority'] ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= ticket_status_class($ticket['status']) ?>">
                                <?= ticket_status_name($ticket['status']) ?>
                            </span>
                        </td>
                        <td><?= format_date($ticket['created_at']) ?></td>
                        <td>
                            <a href="<?= url('/tickets/' . $ticket['id']) ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($lastPage > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/tickets?page=' . ($page - 1) . ($status ? '&status=' . $status : '')) ?>">上一页</a>
        </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $lastPage; $i++): ?>
        <?php if ($i == $page): ?>
        <li class="page-item active"><span class="page-link"><?= $i ?></span></li>
        <?php elseif ($i == 1 || $i == $lastPage || ($i >= $page - 2 && $i <= $page + 2)): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/tickets?page=' . $i . ($status ? '&status=' . $status : '')) ?>"><?= $i ?></a>
        </li>
        <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
        <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($page < $lastPage): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/tickets?page=' . ($page + 1) . ($status ? '&status=' . $status : '')) ?>">下一页</a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>