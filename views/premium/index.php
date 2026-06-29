<?php
$title = '高级会员';
$level = Auth::level();
$user = $user ?? [];
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-dark text-warning">
                <h4 class="mb-0"><i class="bi bi-star-fill me-2"></i>高级会员</h4>
            </div>
            <div class="card-body">
                <?php if ($level >= 2 && !empty($user['premium_expire_at'])): ?>
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    您当前是高级会员，有效期至：<strong><?= date('Y-m-d H:i', strtotime($user['premium_expire_at'])) ?></strong>
                    <?php if (strtotime($user['premium_expire_at']) < time()): ?>
                    <span class="text-danger">（已过期）</span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 plan-card" data-plan="1month" style="cursor: pointer;">
                            <div class="card-body text-center">
                                <h5 class="card-title">1个月</h5>
                                <div class="fs-2 text-primary fw-bold">¥30</div>
                                <small class="text-muted">¥30/月</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 border-primary plan-card" data-plan="3months" style="cursor: pointer;">
                            <div class="card-header bg-primary text-white text-center py-1">
                                <small>推荐</small>
                            </div>
                            <div class="card-body text-center">
                                <h5 class="card-title">3个月</h5>
                                <div class="fs-2 text-primary fw-bold">¥75</div>
                                <small class="text-muted">¥25/月，省¥15</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 plan-card" data-plan="1year" style="cursor: pointer;">
                            <div class="card-header bg-warning text-dark text-center py-1">
                                <small>最划算</small>
                            </div>
                            <div class="card-body text-center">
                                <h5 class="card-title">1年</h5>
                                <div class="fs-2 text-primary fw-bold">¥240</div>
                                <small class="text-muted">¥20/月，省¥120</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <form id="purchaseForm">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="plan" id="selectedPlan" value="3months">
                            
                            <div class="row align-items-end">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">优惠券代码</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="coupon_code" id="couponCode" placeholder="输入优惠券代码（可选）">
                                        <button type="button" class="btn btn-outline-secondary" id="checkCoupon">验证</button>
                                    </div>
                                    <div id="couponResult" class="mt-2"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <label class="form-label">原价</label>
                                            <div class="fs-4" id="originalPrice">¥75</div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">优惠</label>
                                            <div class="fs-4 text-danger" id="discountAmount">-¥0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <label class="form-label">应付金额</label>
                                    <div class="fs-2 text-primary fw-bold" id="finalPrice">¥75</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">您的余额</label>
                                    <div class="fs-5">¥<?= number_format($user['balance'] ?? 0, 2) ?></div>
                                    <?php if (($user['balance'] ?? 0) < 75): ?>
                                    <div class="text-danger">
                                        <i class="bi bi-exclamation-circle me-1"></i>余额不足，请先<a href="<?= url('/wallet') ?>">充值</a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning btn-lg" id="submitBtn" <?= ($user['balance'] ?? 0) < 30 ? 'disabled' : '' ?>>
                                    <i class="bi bi-star-fill me-2"></i>立即购买
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-table me-2"></i>会员权益对比</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-start">权益项目</th>
                                    <th>会员</th>
                                    <th class="bg-warning bg-opacity-25">高级会员</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-start">订单发起</td>
                                    <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                    <td class="bg-warning bg-opacity-10"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                </tr>
                                <tr>
                                    <td class="text-start">订单优先处理</td>
                                    <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                    <td class="bg-warning bg-opacity-10"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                </tr>
                                <tr>
                                    <td class="text-start">特殊身份显示</td>
                                    <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                    <td class="bg-warning bg-opacity-10"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                </tr>
                                <tr>
                                    <td class="text-start">每月福利</td>
                                    <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                    <td class="bg-warning bg-opacity-10"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                </tr>
                                <tr>
                                    <td class="text-start">指定剪辑师</td>
                                    <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                    <td class="bg-warning bg-opacity-10"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    var plans = {
        '1month': { price: 30, name: '1个月' },
        '3months': { price: 75, name: '3个月' },
        '1year': { price: 240, name: '1年' }
    };
    var currentPlan = '3months';
    var currentDiscount = 0;
    var userBalance = <?= $user['balance'] ?? 0 ?>;
    
    $('.plan-card').click(function() {
        $('.plan-card').removeClass('border-primary');
        $(this).addClass('border-primary');
        currentPlan = $(this).data('plan');
        $('#selectedPlan').val(currentPlan);
        currentDiscount = 0;
        $('#couponCode').val('');
        $('#couponResult').html('');
        updatePrices();
    });
    
    $('#checkCoupon').click(function() {
        var code = $('#couponCode').val().trim();
        if (!code) {
            alert('请输入优惠券代码');
            return;
        }
        
        $.ajax({
            url: baseUrl + '/premium/check-coupon',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: {
                csrf_token: $('input[name="csrf_token"]').val(),
                code: code,
                plan: currentPlan
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    currentDiscount = res.discount;
                    $('#couponResult').html('<span class="text-success">' + res.message + '</span>');
                } else {
                    currentDiscount = 0;
                    $('#couponResult').html('<span class="text-danger">' + res.message + '</span>');
                }
                updatePrices();
            },
            error: function() {
                $('#couponResult').html('<span class="text-danger">验证失败</span>');
            }
        });
    });
    
    function updatePrices() {
        var price = plans[currentPlan].price;
        var finalPrice = Math.max(0, price - currentDiscount);
        
        $('#originalPrice').text('¥' + price);
        $('#discountAmount').text('-¥' + currentDiscount.toFixed(2));
        $('#finalPrice').text('¥' + finalPrice.toFixed(2));
        
        if (finalPrice > userBalance) {
            $('#submitBtn').prop('disabled', true).addClass('disabled');
        } else {
            $('#submitBtn').prop('disabled', false).removeClass('disabled');
        }
    }
    
    $('#purchaseForm').submit(function(e) {
        e.preventDefault();
        
        var btn = $('#submitBtn');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>处理中...');
        
        $.ajax({
            url: baseUrl + '/premium/purchase',
            type: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message);
                    btn.prop('disabled', false).html('<i class="bi bi-star-fill me-2"></i>立即购买');
                }
            },
            error: function(xhr) {
                alert('请求失败: ' + (xhr.responseText || '未知错误'));
                btn.prop('disabled', false).html('<i class="bi bi-star-fill me-2"></i>立即购买');
            }
        });
    });
});
</script>
