<?php
$title = '我的钱包';
?>

<style>
.balance-card {
    background: var(--primary);
    color: white;
    border-radius: 8px;
    padding: 2rem;
    border: 1px solid var(--primary);
}

.balance-card .amount {
    font-size: 2.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.balance-card .label {
    font-size: 0.875rem;
    opacity: 0.9;
}

.info-card {
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: var(--white);
}

.info-card .card-header {
    border-bottom: 1px solid var(--border-color);
    padding: 1.25rem 1.5rem;
    font-weight: 600;
    background: var(--gray-50);
}

.info-card .card-body {
    padding: 1.5rem;
}

.tab-custom {
    border: 1px solid var(--border-color);
    background: var(--gray-50);
    border-radius: 6px;
    padding: 0.25rem;
    margin-bottom: 1.5rem;
}

.tab-custom .nav-link {
    border: none;
    border-radius: 4px;
    padding: 0.625rem 1.25rem;
    color: var(--gray-600);
    font-weight: 500;
}

.tab-custom .nav-link.active {
    background: var(--primary);
    color: white;
}

.tab-custom .nav-link:hover:not(.active) {
    background: var(--gray-200);
    color: var(--primary);
}

.quick-amount-btn {
    border: 1px solid var(--border-color);
    background: white;
    border-radius: 6px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    color: var(--gray-600);
}

.quick-amount-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: var(--gray-50);
}

.payment-option {
    border: 1px solid var(--border-color);
    border-radius: 6px;
    padding: 1rem;
    cursor: pointer;
}

.payment-option:hover {
    border-color: var(--primary);
    background: var(--gray-50);
}

.payment-option input:checked + label {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

.table-custom {
    border-radius: 6px;
    overflow: hidden;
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

.badge-custom {
    padding: 0.375rem 0.75rem;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.empty-state {
    padding: 4rem 2rem;
    text-align: center;
    color: var(--gray-400);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 500;
    font-size: 0.75rem;
}

.status-badge.success {
    background: #f0fdf4;
    color: #166534;
}

.status-badge.warning {
    background: #fef3c7;
    color: #92400e;
}

.status-badge.info {
    background: #dbeafe;
    color: #1e40af;
}

.status-badge i {
    font-size: 1rem;
}
</style>

<div class="row">
    <div class="col-lg-4">
        <div class="balance-card mb-4">
            <div class="label">可用余额</div>
            <div class="amount"><?= format_money($user['balance']) ?></div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-wallet2"></i>
                <span>账户总览</span>
            </div>
        </div>
        
        <?php if (!empty($user['in_progress_balance']) && $user['in_progress_balance'] > 0): ?>
        <div class="card info-card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-lock me-2"></i>交易中金额</h5>
            </div>
            <div class="card-body text-center py-4">
                <h3 class="text-info mb-2"><?= format_money($user['in_progress_balance']) ?></h3>
                <p class="text-muted mb-0">订单进行中冻结</p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($user['pending_balance']) && $user['pending_balance'] > 0): ?>
        <div class="card info-card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-hourglass-split me-2"></i>审核中余额</h5>
            </div>
            <div class="card-body text-center py-4">
                <h3 class="text-warning mb-2"><?= format_money($user['pending_balance']) ?></h3>
                <p class="text-muted mb-0">等待财务审核</p>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card info-card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>充值</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-pills tab-custom" id="rechargeTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="online-tab" data-bs-toggle="tab" data-bs-target="#online" type="button">
                            <i class="bi bi-credit-card me-1"></i>在线支付
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="manual-tab" data-bs-toggle="tab" data-bs-target="#manual" type="button">
                            <i class="bi bi-person-plus me-1"></i>人工充值
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content" id="rechargeTabContent">
                    <div class="tab-pane fade show active" id="online" role="tabpanel">
                        <form id="onlineRechargeForm">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <div class="mb-4">
                                <label class="form-label fw-bold">充值金额</label>
                                <div class="input-group">
                                    <span class="input-group-text">¥</span>
                                    <input type="number" name="amount" id="onlineAmount" class="form-control" step="0.01" min="1" max="100000" required placeholder="最低1元">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">快捷金额</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn quick-amount-btn quick-amount" data-amount="10">¥10</button>
                                    <button type="button" class="btn quick-amount-btn quick-amount" data-amount="50">¥50</button>
                                    <button type="button" class="btn quick-amount-btn quick-amount" data-amount="100">¥100</button>
                                    <button type="button" class="btn quick-amount-btn quick-amount" data-amount="200">¥200</button>
                                    <button type="button" class="btn quick-amount-btn quick-amount" data-amount="500">¥500</button>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">支付方式</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="payment-option">
                                            <input type="radio" class="d-none" name="pay_type" id="wechat" value="wechat" checked>
                                            <label class="d-block text-center py-3 mb-0" for="wechat">
                                                <i class="bi bi-wechat fs-3 d-block mb-2"></i>
                                                <span class="fw-bold">微信支付</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="payment-option">
                                            <input type="radio" class="d-none" name="pay_type" id="alipay" value="alipay">
                                            <label class="d-block text-center py-3 mb-0" for="alipay">
                                                <i class="bi bi-alipay fs-3 d-block mb-2"></i>
                                                <span class="fw-bold">支付宝</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success" id="btnOnlineRecharge">
                                    <i class="bi bi-qr-code me-1"></i>立即充值
                                </button>
                            </div>
                            <div class="alert alert-info py-2 mt-3">
                                <i class="bi bi-info-circle me-1"></i>
                                支持微信和支付宝扫码支付，自动到账
                            </div>
                        </form>
                    </div>
                    
                    <div class="tab-pane fade" id="manual" role="tabpanel">
                        <form method="POST" action="<?= url('/wallet/recharge') ?>">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <div class="mb-4">
                                <label class="form-label fw-bold">充值金额</label>
                                <div class="input-group">
                                    <span class="input-group-text">¥</span>
                                    <input type="number" name="amount" class="form-control" step="0.01" min="1" max="100000" required placeholder="最低1元">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">备注</label>
                                <input type="text" name="remark" class="form-control" placeholder="可选">
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-outline-success">
                                    <i class="bi bi-check-lg me-1"></i>提交充值申请
                                </button>
                            </div>
                            <div class="alert alert-warning py-2 mt-3">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                人工充值需管理员审核后到账
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card info-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-dash-circle me-2"></i>提现</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('/wallet/withdraw') ?>" id="withdrawForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-4">
                        <label class="form-label fw-bold">提现金额</label>
                        <div class="input-group">
                            <span class="input-group-text">¥</span>
                            <input type="number" name="amount" class="form-control" step="0.01" min="1" max="<?= $user['balance'] ?>" required>
                        </div>
                        <small class="text-muted">可提现: <?= format_money($user['balance']) ?></small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">提现方式</label>
                        <select name="withdraw_method" class="form-select" id="withdrawMethod">
                            <option value="bank">银行卡</option>
                            <option value="alipay">支付宝</option>
                            <option value="wechat">微信</option>
                        </select>
                    </div>
                    
                    <div id="bankFields">
                        <div class="mb-3">
                            <label class="form-label">银行名称</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="例如：中国工商银行">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">银行卡号</label>
                            <input type="text" name="bank_account" class="form-control" placeholder="请输入银行卡号">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">持卡人姓名</label>
                            <input type="text" name="bank_holder" class="form-control" placeholder="请输入持卡人姓名">
                        </div>
                    </div>
                    
                    <div id="alipayFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">支付宝账号</label>
                            <input type="text" name="alipay_account" class="form-control" placeholder="请输入支付宝账号">
                        </div>
                    </div>
                    
                    <div id="wechatFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">微信账号</label>
                            <input type="text" name="wechat_account" class="form-control" placeholder="请输入微信账号">
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-lg me-1"></i>申请提现
                        </button>
                    </div>
                    <div class="alert alert-info py-2 mt-3">
                        <i class="bi bi-info-circle me-1"></i>
                        提现需经财务审核通过后才会打款
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <?php if (!empty($pendingWithdrawals)): ?>
        <div class="card info-card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-hourglass-split me-2"></i>待审核提现</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th>申请时间</th>
                                <th>金额</th>
                                <th>状态</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingWithdrawals as $w): ?>
                            <tr>
                                <td><?= format_date($w['created_at']) ?></td>
                                <td class="text-warning fw-bold"><?= format_money($w['amount']) ?></td>
                                <td>
                                    <span class="status-badge warning">
                                        <i class="bi bi-hourglass-split"></i>
                                        等待审核
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card info-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>交易记录</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($transactions)): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p class="mb-0">暂无交易记录</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th>时间</th>
                                <th>类型</th>
                                <th>金额</th>
                                <th>余额</th>
                                <th>说明</th>
                            </tr>
                        </thead>
                        <tbody id="transactionList">
                            <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td><?= format_date($tx['created_at']) ?></td>
                                <td>
                                    <?php
                                    $typeLabels = [
                                        'recharge' => ['label' => '充值', 'class' => 'success'],
                                        'income' => ['label' => '收入', 'class' => 'primary'],
                                        'expense' => ['label' => '支出', 'class' => 'danger'],
                                        'withdraw' => ['label' => '提现', 'class' => 'warning'],
                                        'refund' => ['label' => '退款', 'class' => 'info'],
                                        'labor_fee' => ['label' => '劳动费', 'class' => 'secondary']
                                    ];
                                    $typeInfo = $typeLabels[$tx['type']] ?? ['label' => $tx['type'], 'class' => 'secondary'];
                                    ?>
                                    <span class="badge bg-<?= $typeInfo['class'] ?>"><?= $typeInfo['label'] ?></span>
                                </td>
                                <td class="fw-bold <?= in_array($tx['type'], ['recharge', 'income', 'refund']) ? 'text-success' : 'text-danger' ?>">
                                    <?= in_array($tx['type'], ['recharge', 'income', 'refund']) ? '+' : '-' ?><?= format_money($tx['amount']) ?>
                                </td>
                                <td><?= format_money($tx['balance_after']) ?></td>
                                <td class="text-muted small"><?= escape($tx['description'] ?? '-') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.quick-amount').click(function() {
        var amount = $(this).data('amount');
        $('#onlineAmount').val(amount);
    });
    
    $('#withdrawMethod').change(function() {
        var method = $(this).val();
        $('#bankFields, #alipayFields, #wechatFields').hide();
        
        if (method === 'bank') {
            $('#bankFields').show();
        } else if (method === 'alipay') {
            $('#alipayFields').show();
        } else if (method === 'wechat') {
            $('#wechatFields').show();
        }
    });
    
    $('#onlineRechargeForm').submit(function(e) {
        e.preventDefault();
        
        var amount = $('#onlineAmount').val();
        var payType = $('input[name="pay_type"]:checked').val();
        
        if (!amount || amount < 1) {
            alert('请输入有效的充值金额');
            return;
        }
        
        $.ajax({
            url: '<?= url("/payment/create") ?>',
            type: 'POST',
            data: {
                amount: amount,
                pay_type: payType,
                csrf_token: '<?= csrf_token() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    if (response.qr_code) {
                        window.open(response.qr_code, '_blank');
                    } else if (response.redirect_url) {
                        window.open(response.redirect_url, '_blank');
                    }
                    alert('支付页面已打开，请完成支付');
                } else {
                    alert(response.message || '创建支付订单失败');
                }
            },
            error: function() {
                alert('网络错误，请重试');
            }
        });
    });
});
</script>
