<?php
$title = '订单列表';
?>

<style>
.order-header {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.9) 0%, rgba(37, 99, 235, 0.95) 100%);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    color: white;
    padding: 2rem;
    border-radius: 1rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.2);
    animation: fadeInDown 0.6s ease;
}

.order-header h4 {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.order-header .subtitle {
    opacity: 0.95;
    font-size: 0.95rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.filter-card {
    border: 1px solid rgba(229, 231, 235, 0.5);
    border-radius: 1rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.filter-card:hover {
    box-shadow: 0 8px 30px rgba(59, 130, 246, 0.15);
    transform: translateY(-2px);
}

.filter-card .card-body {
    padding: 1.5rem;
}

.order-table-card {
    border: 1px solid rgba(229, 231, 235, 0.5);
    border-radius: 1rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.order-table-card:hover {
    box-shadow: 0 8px 30px rgba(59, 130, 246, 0.15);
    transform: translateY(-2px);
}

.order-table-card .table {
    margin-bottom: 0;
}

.order-table-card thead th {
    background: linear-gradient(135deg, rgba(219, 234, 254, 0.8) 0%, rgba(191, 219, 254, 0.9) 100%);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: none;
    padding: 1rem;
    font-weight: 600;
    color: #1f2937;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.order-table-card tbody tr {
    transition: all 0.2s ease;
    border-bottom: 1px solid rgba(229, 231, 235, 0.5);
}

.order-table-card tbody tr:hover {
    background: linear-gradient(135deg, rgba(219, 234, 254, 0.6) 0%, rgba(255, 255, 255, 0.8) 100%);
    backdrop-filter: blur(5px);
    transform: scale(1.01);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
}

.order-table-card tbody td {
    padding: 1rem;
    vertical-align: middle;
    border: none;
}

.order-table-card tbody tr:last-child {
    border-bottom: none;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 2rem;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.status-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.status-badge.pending {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.status-badge.accepted {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
}

.status-badge.in_progress {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
}

.status-badge.revision {
    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(249, 115, 22, 0.3);
}

.status-badge.completed {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
}

.status-badge.cancelled {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(107, 114, 128, 0.3);
}

.order-link {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.order-link:hover {
    color: #2563eb;
    text-decoration: none;
    transform: translateX(5px);
}

.btn-filter {
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.btn-filter::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-filter:hover::before {
    left: 100%;
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
}

.btn-filter-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-filter-primary:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
}

.btn-filter-secondary {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    color: #6c757d;
    border-color: #dee2e6;
}

.btn-filter-secondary:hover {
    background: rgba(243, 244, 246, 0.95);
    color: #495057;
    border-color: #adb5bd;
}

.btn-create-order {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    position: relative;
    overflow: hidden;
}

.btn-create-order::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-create-order:hover::before {
    left: 100%;
}

.btn-create-order:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
}

.btn-view-order {
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 2px solid #3b82f6;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    color: #3b82f6;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.1);
}

.btn-view-order:hover {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border-color: transparent;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-accept-order {
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(34, 197, 94, 0.2);
    position: relative;
    overflow: hidden;
}

.btn-accept-order::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-accept-order:hover::before {
    left: 100%;
}

.btn-accept-order:hover {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    color: white;
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
}

.pagination .page-link {
    border: 1px solid rgba(229, 231, 235, 0.5);
    padding: 0.75rem 1rem;
    margin: 0 0.25rem;
    border-radius: 0.5rem;
    color: #3b82f6;
    font-weight: 500;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
}

.pagination .page-link:hover {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.empty-state {
    padding: 4rem 2rem;
    text-align: center;
    color: #a0aec0;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state p {
    font-size: 1.1rem;
    margin-bottom: 0;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-select {
    border-radius: 0.75rem;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
}

.form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
    background: rgba(255, 255, 255, 0.98);
}
</style>

<div class="order-header">
    <h4><i class="bi bi-list-task me-2"></i>订单列表</h4>
    <div class="subtitle">管理和跟踪所有订单状态</div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <a href="<?= url('/orders/create') ?>" class="btn btn-create-order">
        <i class="bi bi-plus-lg me-1"></i>发布订单
    </a>
</div>

<div class="filter-card">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold mb-2">订单状态</label>
                <select name="status" class="form-select">
                    <option value="">全部状态</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>待接单</option>
                    <option value="accepted" <?= $status === 'accepted' ? 'selected' : '' ?>>已接单</option>
                    <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>进行中</option>
                    <option value="revision" <?= $status === 'revision' ? 'selected' : '' ?>>整改中</option>
                    <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>已完成</option>
                    <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>已取消</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-filter btn-filter-primary">
                        <i class="bi bi-search me-1"></i>筛选
                    </button>
                    <a href="<?= url('/orders') ?>" class="btn btn-filter btn-filter-secondary">重置</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="order-table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>订单号</th>
                        <th>标题</th>
                        <th>视频类型</th>
                        <?php if ($level >= 3): ?>
                        <th>客户</th>
                        <?php endif; ?>
                        <?php if ($level >= 4): ?>
                        <th>剪辑师</th>
                        <?php endif; ?>
                        <th>状态</th>
                        <th>截止日期</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="<?= $level >= 4 ? 8 : ($level >= 3 ? 7 : 6) ?>">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>暂无订单</p>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><code><?= escape($order['order_no']) ?></code></td>
                            <td>
                                <a href="<?= url('/orders/' . $order['id']) ?>" class="order-link">
                                    <?= escape(truncate($order['title'], 25)) ?>
                                </a>
                            </td>
                            <td><?= escape($order['video_type_name'] ?? '-') ?></td>
                            <?php if ($level >= 3): ?>
                            <td><?= escape($order['client_name'] ?? '-') ?></td>
                            <?php endif; ?>
                            <?php if ($level >= 4): ?>
                            <td><?= escape($order['editor_name'] ?? '-') ?></td>
                            <?php endif; ?>
                            <td>
                                <span class="status-badge <?= $order['status'] ?>">
                                    <?= order_status_name($order['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= escape($order['deadline']) ?>
                                <?php if (strtotime($order['deadline']) < time() && !in_array($order['status'], ['completed', 'cancelled'])): ?>
                                    <span class="text-danger ms-1"><i class="bi bi-exclamation-circle"></i></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= url('/orders/' . $order['id']) ?>" class="btn btn-view-order">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if ($order['status'] === 'pending' && $level == 3): ?>
                                <button class="btn btn-accept-order btn-accept" data-id="<?= $order['id'] ?>">
                                    <i class="bi bi-check-lg"></i> 接单
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php if ($lastPage > 1): ?>
    <div class="card-footer bg-white border-0 pt-3">
        <nav>
            <ul class="pagination justify-content-center mb-0">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&status=<?= $status ?>">上一页</a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&status=<?= $status ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $lastPage): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&status=<?= $status ?>">下一页</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<script>
$(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    $('.btn-accept').click(function() {
        var btn = $(this);
        var orderId = btn.data('id');
        
        if (!confirm('确定要接取这个订单吗？')) return;
        
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
        
        $.post('/orders/' + orderId + '/accept', function(res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message);
                btn.prop('disabled', false).html('<i class="bi bi-check-lg"></i> 接单');
            }
        });
    });
});
</script>
