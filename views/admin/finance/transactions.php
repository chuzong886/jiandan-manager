<?php
$title = '交易记录';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>交易记录</h4>
    <div>
        <a href="<?= url('/admin/finance') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>返回
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">交易类型</label>
                <select name="type" class="form-select">
                    <option value="">全部</option>
                    <option value="recharge" <?= $type === 'recharge' ? 'selected' : '' ?>>充值</option>
                    <option value="withdraw" <?= $type === 'withdraw' ? 'selected' : '' ?>>提现</option>
                    <option value="income" <?= $type === 'income' ? 'selected' : '' ?>>收入</option>
                    <option value="expense" <?= $type === 'expense' ? 'selected' : '' ?>>支出</option>
                    <option value="refund" <?= $type === 'refund' ? 'selected' : '' ?>>退款</option>
                    <option value="service_fee" <?= $type === 'service_fee' ? 'selected' : '' ?>>服务费</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">用户ID</label>
                <input type="number" name="user_id" class="form-control" value="<?= $userId ?: '' ?>" placeholder="输入用户ID">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-1"></i>筛选
                </button>
                <a href="<?= url('/admin/finance/transactions') ?>" class="btn btn-outline-secondary">重置</a>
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
                        <th>ID</th>
                        <th>用户</th>
                        <th>类型</th>
                        <th>金额</th>
                        <th>描述</th>
                        <th>状态</th>
                        <th>时间</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">暂无交易记录</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?= $transaction['id'] ?></td>
                            <td>
                                <?= escape($transaction['username']) ?>
                                <small class="text-muted">(ID: <?= $transaction['user_id'] ?>)</small>
                            </td>
                            <td>
                                <?php
                                $typeLabels = [
                                    'recharge' => ['label' => '充值', 'class' => 'success'],
                                    'withdraw' => ['label' => '提现', 'class' => 'warning'],
                                    'income' => ['label' => '收入', 'class' => 'primary'],
                                    'expense' => ['label' => '支出', 'class' => 'danger'],
                                    'refund' => ['label' => '退款', 'class' => 'info'],
                                    'service_fee' => ['label' => '服务费', 'class' => 'warning']
                                ];
                                $typeInfo = $typeLabels[$transaction['type']] ?? ['label' => $transaction['type'], 'class' => 'secondary'];
                                ?>
                                <span class="badge bg-<?= $typeInfo['class'] ?>"><?= $typeInfo['label'] ?></span>
                            </td>
                            <td class="<?= in_array($transaction['type'], ['income', 'recharge', 'refund']) ? 'text-success' : 'text-danger' ?>">
                                <?= in_array($transaction['type'], ['income', 'recharge', 'refund']) ? '+' : '-' ?>
                                <?= format_money($transaction['amount']) ?>
                            </td>
                            <td><?= escape(truncate($transaction['description'], 50)) ?></td>
                            <td>
                                <span class="badge bg-<?= $transaction['status'] === 'completed' ? 'success' : 'warning' ?>">
                                    <?= $transaction['status'] === 'completed' ? '已完成' : '处理中' ?>
                                </span>
                            </td>
                            <td><?= format_date($transaction['created_at']) ?></td>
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
            <a class="page-link" href="<?= url('/admin/finance/transactions?page=' . ($page - 1) . '&type=' . $type . '&user_id=' . $userId) ?>">上一页</a>
        </li>
        <?php endif; ?>
        
        <?php for ($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= url('/admin/finance/transactions?page=' . $i . '&type=' . $type . '&user_id=' . $userId) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        
        <?php if ($page < $lastPage): ?>
        <li class="page-item">
            <a class="page-link" href="<?= url('/admin/finance/transactions?page=' . ($page + 1) . '&type=' . $type . '&user_id=' . $userId) ?>">下一页</a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>
