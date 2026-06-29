<?php
$title = '财务管理';
?>

<style>
.stats-card {
    background: var(--primary);
    color: white;
    border-radius: 8px;
    padding: 1.5rem;
    border: 1px solid var(--primary);
}

.stats-card.success {
    background: var(--success);
    border-color: var(--success);
}

.stats-card.danger {
    background: var(--danger);
    border-color: var(--danger);
}

.stats-card.warning {
    background: var(--warning);
    border-color: var(--warning);
}

.stats-card.info {
    background: var(--info);
    border-color: var(--info);
}

.stats-card .icon {
    font-size: 2.5rem;
    opacity: 0.9;
    margin-bottom: 0.5rem;
}

.stats-card .label {
    font-size: 0.875rem;
    opacity: 0.9;
    margin-bottom: 0.25rem;
}

.stats-card .value {
    font-size: 2rem;
    font-weight: 600;
}

.stats-card .sub-value {
    font-size: 0.75rem;
    opacity: 0.8;
}

.action-card {
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: var(--white);
}

.action-card .card-header {
    padding: 1.25rem 1.5rem;
    font-weight: 600;
    border-bottom: 1px solid var(--border-color);
    background: var(--gray-50);
}

.action-card .list-group-item {
    border: none;
    border-bottom: 1px solid var(--border-color);
    padding: 1rem 1.5rem;
}

.action-card .list-group-item:hover {
    background: var(--gray-50);
}

.action-btn {
    border-radius: 6px;
    padding: 0.5rem 0.75rem;
    font-weight: 500;
    border: none;
}

.action-btn-success {
    background: var(--success);
    color: white;
}

.action-btn-success:hover {
    background: #16a34a;
}

.action-btn-danger {
    background: var(--danger);
    color: white;
}

.action-btn-danger:hover {
    background: #dc2626;
}

.action-btn-outline {
    background: transparent;
    border: 1px solid var(--danger);
    color: var(--danger);
}

.action-btn-outline:hover {
    background: var(--danger);
    color: white;
}

.empty-state {
    padding: 3rem;
    text-align: center;
    color: var(--gray-400);
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.badge-custom {
    padding: 0.375rem 0.75rem;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table-custom thead {
    background: var(--gray-50);
    color: var(--gray-800);
}

.table-custom thead th {
    border-bottom: 1px solid var(--border-color);
    padding: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
}

.table-custom tbody tr {
    border-bottom: 1px solid var(--border-color);
}

.table-custom tbody tr:hover {
    background: var(--gray-50);
}
</style>

<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="mb-1 fw-bold">
            <i class="bi bi-cash-stack me-2"></i>财务管理
        </h2>
        <p class="text-muted mb-0">管理平台财务数据和交易记录</p>
    </div>
    
    <a href="<?= url('/admin/payment-configs') ?>" class="btn btn-primary action-btn">
        <i class="bi bi-credit-card me-1"></i>支付配置
    </a>
</div>

<div class="row mb-5">
    <div class="col-md-3 mb-4">
        <div class="stats-card success">
            <div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="label">平台预存金额</div>
            <div class="value"><?= format_money($stats['total_balance'] ?? 0) ?></div>
            <div class="sub-value">所有用户余额总和</div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stats-card danger">
            <div class="icon"><i class="bi bi-graph-down-arrow"></i></div>
            <div class="label">成功提现金额</div>
            <div class="value"><?= format_money($stats['total_expense'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stats-card warning">
            <div class="icon"><i class="bi bi-clock-history"></i></div>
            <div class="label">待处理提现</div>
            <div class="value"><?= format_money($withdrawalStats['pending_amount'] ?? 0) ?></div>
            <div class="sub-value"><?= $withdrawalStats['pending_count'] ?? 0 ?> 笔待处理</div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stats-card info">
            <div class="icon"><i class="bi bi-percent"></i></div>
            <div class="label">平台所得服务费</div>
            <div class="value"><?= format_money($serviceFeeStats['total_service_fee'] ?? 0) ?></div>
            <div class="sub-value"><?= $serviceFeeStats['total_orders'] ?? 0 ?> 笔订单</div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-lg-4 mb-4">
        <div class="card action-card h-100">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-cash-stack me-2"></i>待审核提现</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pendingWithdrawals)): ?>
                <div class="empty-state">
                    <i class="bi bi-check-circle"></i>
                    <p class="mb-0">暂无待审核提现</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush" style="max-height: 350px; overflow-y: auto;">
                    <?php foreach ($pendingWithdrawals as $w): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold mb-1"><?= escape($w['username']) ?></div>
                                <div class="text-muted small">
                                    <i class="bi bi-cash me-1"></i><?= format_money($w['amount']) ?>
                                    <span class="mx-2">·</span>
                                    <i class="bi bi-calendar me-1"></i><?= format_date($w['created_at']) ?>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn action-btn-success btn-approve-withdraw" 
                                        data-id="<?= $w['id'] ?>" title="批准">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button type="button" class="btn action-btn-danger btn-reject-withdraw" 
                                        data-id="<?= $w['id'] ?>" title="拒绝">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card action-card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>待审核充值</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pendingRecharges)): ?>
                <div class="empty-state">
                    <i class="bi bi-check-circle"></i>
                    <p class="mb-0">暂无待审核充值</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush" style="max-height: 350px; overflow-y: auto;">
                    <?php foreach ($pendingRecharges as $r): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold mb-1">用户ID: <?= $r['user_id'] ?></div>
                                <div class="text-muted small">
                                    <i class="bi bi-cash me-1"></i><?= format_money($r['amount']) ?>
                                    <span class="mx-2">·</span>
                                    <i class="bi bi-calendar me-1"></i><?= format_date($r['created_at']) ?>
                                    <?php if (strpos($r['description'], '人工充值') !== false): ?>
                                    <span class="badge-custom bg-secondary ms-2">人工</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn action-btn-success btn-approve-recharge" 
                                        data-id="<?= $r['id'] ?>" title="批准">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button type="button" class="btn action-btn-danger btn-reject-recharge" 
                                        data-id="<?= $r['id'] ?>" title="拒绝">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card action-card h-100">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>订单异议</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($disputedOrders)): ?>
                <div class="empty-state">
                    <i class="bi bi-check-circle"></i>
                    <p class="mb-0">暂无异议订单</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush" style="max-height: 350px; overflow-y: auto;">
                    <?php foreach ($disputedOrders as $d): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold mb-1"><?= escape(truncate($d['title'], 20)) ?></div>
                                <div class="text-muted small">
                                    <i class="bi bi-cash me-1"></i><?= format_money($d['final_price'] ?? $d['quoted_price'] ?? $d['price']) ?>
                                    <span class="mx-2">·</span>
                                    <i class="bi bi-calendar me-1"></i><?= format_date($d['cancel_request_at']) ?>
                                </div>
                            </div>
                            <button type="button" class="btn action-btn-outline btn-sm btn-resolve-dispute" 
                                    data-id="<?= $d['id'] ?>" data-title="<?= escape($d['title']) ?>"
                                    data-amount="<?= $d['final_price'] ?? $d['quoted_price'] ?? $d['price'] ?>">
                                <i class="bi bi-gear me-1"></i>处理
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card action-card mb-5">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-gear me-2"></i>服务费设置</h5>
    </div>
    <div class="card-body">
        <form id="serviceFeeForm">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <label class="form-label fw-bold">服务费率（%）</label>
                    <div class="input-group">
                        <input type="number" step="0.01" min="0" max="100" class="form-control" 
                               name="service_fee_rate" id="serviceFeeRate" 
                               value="<?= $serviceFeeRate ?? 0 ?>" required>
                        <span class="input-group-text">%</span>
                    </div>
                    <small class="text-muted">剪辑师完成订单后扣除的服务费比例</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">预计服务费</label>
                    <div class="input-group">
                        <span class="input-group-text">¥</span>
                        <input type="text" class="form-control" id="estimatedFee" readonly 
                               value="<?= format_money($serviceFeeStats['total_service_fee'] ?? 0) ?>">
                    </div>
                    <small class="text-muted">基于当前订单价格计算</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i>保存设置
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="disputeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>处理订单异议</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="disputeForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="order_id" id="disputeOrderId">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">订单信息</label>
                        <div id="disputeOrderTitle" class="p-3 bg-light rounded"></div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">涉及金额</label>
                        <div id="disputeAmount" class="fs-4 text-danger fw-bold"></div>
                        <input type="hidden" id="disputeTotalAmount">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">处理方案</label>
                        <div class="card p-3">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="resolution_type" id="resolutionFullEditor" value="full_editor" checked>
                                <label class="form-check-label" for="resolutionFullEditor">
                                    <i class="bi bi-person-check me-2"></i>全额支付给剪辑师
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="resolution_type" id="resolutionFullClient" value="full_client">
                                <label class="form-check-label" for="resolutionFullClient">
                                    <i class="bi bi-person-x me-2"></i>全额退还给顾客
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="resolution_type" id="resolutionPartial" value="partial">
                                <label class="form-check-label" for="resolutionPartial">
                                    <i class="bi bi-percent me-2"></i>部分退款
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div id="partialSection" class="mb-4" style="display:none;">
                        <label class="form-label fw-bold">分配金额</label>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">剪辑师获得</label>
                                <div class="input-group">
                                    <span class="input-group-text">¥</span>
                                    <input type="number" step="0.01" min="0" class="form-control" name="editor_amount" id="editorAmount" value="0">
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">顾客获得</label>
                                <div class="input-group">
                                    <span class="input-group-text">¥</span>
                                    <input type="number" step="0.01" min="0" class="form-control" name="client_amount" id="clientAmount" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info py-2">
                            <i class="bi bi-info-circle me-1"></i>
                            合计: <span id="partialTotal" class="fw-bold">¥0.00</span>
                            <span class="text-danger ms-2" id="partialWarning" style="display:none;">金额不等于总金额!</span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">处理说明</label>
                        <textarea name="resolution" class="form-control" rows="3" required placeholder="请输入处理说明..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                <button type="button" class="btn btn-danger" id="submitDispute">
                    <i class="bi bi-check-circle me-1"></i>确认处理
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card action-card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>最近交易记录</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>用户</th>
                        <th>类型</th>
                        <th class="text-end">金额</th>
                        <th>描述</th>
                        <th>时间</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentTransactions)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            暂无交易记录
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($recentTransactions as $t): ?>
                        <tr>
                            <td><?= escape($t['username'] ?? '系统') ?></td>
                            <td>
                                <?php
                                $typeLabels = [
                                    'recharge' => '<span class="badge-custom bg-success">充值</span>',
                                    'withdraw' => '<span class="badge-custom bg-danger">提现</span>',
                                    'income' => '<span class="badge-custom bg-primary">收入</span>',
                                    'expense' => '<span class="badge-custom bg-warning">支出</span>',
                                    'refund' => '<span class="badge-custom bg-info">退款</span>'
                                ];
                                echo $typeLabels[$t['type']] ?? '<span class="badge-custom bg-secondary">' . $t['type'] . '</span>';
                                ?>
                            </td>
                            <td class="text-end <?= in_array($t['type'], ['recharge', 'income', 'refund']) ? 'text-success' : 'text-danger' ?>">
                                <?= in_array($t['type'], ['recharge', 'income', 'refund']) ? '+' : '-' ?>
                                <?= format_money($t['amount']) ?>
                            </td>
                            <td><?= escape($t['description'] ?? '-') ?></td>
                            <td><?= format_date($t['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.btn-approve-withdraw').click(function() {
        var id = $(this).data('id');
        if (confirm('确定批准此提现申请吗？')) {
            $.post('<?= url('/admin/finance/approve-withdraw') ?>', {
                id: id,
                csrf_token: '<?= csrf_token() ?>'
            }, function(response) {
                if (response.success) {
                    alert('提现已批准');
                    location.reload();
                } else {
                    alert(response.message || '操作失败');
                }
            }, 'json');
        }
    });
    
    $('.btn-reject-withdraw').click(function() {
        var id = $(this).data('id');
        if (confirm('确定拒绝此提现申请吗？')) {
            $.post('<?= url('/admin/finance/reject-withdraw') ?>', {
                id: id,
                csrf_token: '<?= csrf_token() ?>'
            }, function(response) {
                if (response.success) {
                    alert('提现已拒绝');
                    location.reload();
                } else {
                    alert(response.message || '操作失败');
                }
            }, 'json');
        }
    });
    
    $('.btn-approve-recharge').click(function() {
        var id = $(this).data('id');
        if (confirm('确定批准此充值申请吗？')) {
            $.post('<?= url('/admin/finance/approve-recharge') ?>', {
                id: id,
                csrf_token: '<?= csrf_token() ?>'
            }, function(response) {
                if (response.success) {
                    alert('充值已批准');
                    location.reload();
                } else {
                    alert(response.message || '操作失败');
                }
            }, 'json');
        }
    });
    
    $('.btn-reject-recharge').click(function() {
        var id = $(this).data('id');
        if (confirm('确定拒绝此充值申请吗？')) {
            $.post('<?= url('/admin/finance/reject-recharge') ?>', {
                id: id,
                csrf_token: '<?= csrf_token() ?>'
            }, function(response) {
                if (response.success) {
                    alert('充值已拒绝');
                    location.reload();
                } else {
                    alert(response.message || '操作失败');
                }
            }, 'json');
        }
    });
    
    $('.btn-resolve-dispute').click(function() {
        var id = $(this).data('id');
        var title = $(this).data('title');
        var amount = $(this).data('amount');
        
        $('#disputeOrderId').val(id);
        $('#disputeOrderTitle').text(title);
        $('#disputeAmount').text('¥' + amount);
        $('#disputeTotalAmount').val(amount);
        
        new bootstrap.Modal(document.getElementById('disputeModal')).show();
    });
    
    $('input[name="resolution_type"]').change(function() {
        if ($(this).val() === 'partial') {
            $('#partialSection').show();
        } else {
            $('#partialSection').hide();
        }
    });
    
    $('#editorAmount, #clientAmount').on('input', function() {
        var editor = parseFloat($('#editorAmount').val()) || 0;
        var client = parseFloat($('#clientAmount').val()) || 0;
        var total = editor + client;
        var expected = parseFloat($('#disputeTotalAmount').val()) || 0;
        
        $('#partialTotal').text('¥' + total.toFixed(2));
        
        if (Math.abs(total - expected) > 0.01) {
            $('#partialWarning').show();
        } else {
            $('#partialWarning').hide();
        }
    });
    
    $('#submitDispute').click(function() {
        var formData = $('#disputeForm').serialize();
        
        $.post('<?= url('/admin/finance/resolve-dispute') ?>', formData, function(response) {
            if (response.success) {
                alert('异议已处理');
                bootstrap.Modal.getInstance(document.getElementById('disputeModal')).hide();
                location.reload();
            } else {
                alert(response.message || '操作失败');
            }
        }, 'json');
    });
    
    $('#serviceFeeForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var btn = $(this).find('button[type="submit"]');
        
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>保存中...');
        
        $.post('<?= url('/admin/finance/update-service-fee') ?>', formData, function(response) {
            if (response.success) {
                alert('服务费设置已保存');
                location.reload();
            } else {
                alert(response.message || '保存失败');
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>保存设置');
            }
        }, 'json').fail(function() {
            alert('网络错误，请重试');
            btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>保存设置');
        });
    });
});
</script>
