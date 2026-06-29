<?php
$title = '扫码支付';
$payTypeLabels = [
    'wechat' => '微信支付',
    'alipay' => '支付宝'
];
$payTypeLabel = $payTypeLabels[$payment['pay_type']] ?? '在线支付';
$payTypeColor = $payment['pay_type'] === 'wechat' ? 'success' : 'primary';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-<?= $payTypeColor ?> text-white">
                <h5 class="mb-0">
                    <i class="bi bi-<?= $payment['pay_type'] === 'wechat' ? 'wechat' : 'alipay' ?> me-2"></i>
                    <?= $payTypeLabel ?>
                </h5>
            </div>
            <div class="card-body text-center py-4">
                <div id="qrcodeContainer" class="d-flex justify-content-center mb-3">
                    <p class="text-muted">正在生成支付二维码...</p>
                </div>
                <div id="payInfo" style="display:none;">
                    <p class="mb-2">订单号：<strong><?= $payment['pay_id'] ?></strong></p>
                    <p class="mb-2">支付金额：<strong class="text-danger fs-3">¥<?= number_format($payment['amount'], 2) ?></strong></p>
                    <div class="alert alert-warning py-2 mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <strong>请使用<?= $payTypeLabel ?>扫描上方二维码完成支付</strong>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted">支付倒计时：</span>
                        <span class="badge bg-danger fs-5" id="countdown">05:00</span>
                    </div>
                    <p class="text-muted small mb-0">支付成功后页面将自动跳转</p>
                </div>
            </div>
            <div class="card-footer justify-content-center">
                <button type="button" class="btn btn-outline-secondary me-2" id="btnCancelPay">
                    <i class="bi bi-x-lg me-1"></i>取消支付
                </button>
                <button type="button" class="btn btn-<?= $payTypeColor ?>" id="btnCheckPay">
                    <i class="bi bi-check-lg me-1"></i>我已支付
                </button>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>支付说明</h5>
            </div>
            <div class="card-body">
                <ul>
                    <li>请使用<?= $payTypeLabel ?>扫描上方二维码完成支付</li>
                    <li>支付金额必须与订单金额一致，否则无法到账</li>
                    <li>支付成功后，资金将自动充值到您的账户余额</li>
                    <li>如遇到问题，请联系客服或提交工单</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
$(function() {
    var payId = '<?= $payment['pay_id'] ?>';
    var payUrl = '<?= $payment['pay_url'] ?? '' ?>';
    var checkInterval = null;
    var countdownInterval = null;
    var remainingSeconds = 300;
    
    if (payUrl) {
        $('#qrcodeContainer').html('<div id="qrcode" style="display:inline-block;"></div>');
        $('#payInfo').show();
        
        new QRCode(document.getElementById('qrcode'), {
            text: payUrl,
            width: 200,
            height: 200,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
        
        startCountdown();
        checkInterval = setInterval(checkPayment, 2000);
    } else {
        $('#qrcodeContainer').html('<p class="text-danger">获取支付二维码失败，请返回重试</p>');
    }
    
    function startCountdown() {
        updateCountdownDisplay();
        countdownInterval = setInterval(function() {
            remainingSeconds--;
            updateCountdownDisplay();
            if (remainingSeconds <= 0) {
                clearInterval(countdownInterval);
                clearInterval(checkInterval);
                alert('支付超时，请重新下单');
                window.location.href = '/wallet';
            }
        }, 1000);
    }
    
    function updateCountdownDisplay() {
        var minutes = Math.floor(remainingSeconds / 60);
        var seconds = remainingSeconds % 60;
        $('#countdown').text(
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0')
        );
    }
    
    function checkPayment() {
        $.ajax({
            url: '/payment/check/' + payId,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.paid) {
                    clearInterval(checkInterval);
                    clearInterval(countdownInterval);
                    alert('充值成功！金额：¥' + res.amount);
                    window.location.href = '/wallet';
                }
            }
        });
    }
    
    $('#btnCheckPay').click(function() {
        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>检查中...');
        
        $.ajax({
            url: '/payment/check/' + payId,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.paid) {
                    clearInterval(checkInterval);
                    clearInterval(countdownInterval);
                    alert('充值成功！金额：¥' + res.amount);
                    window.location.href = '/wallet';
                } else {
                    alert('暂未检测到支付，请稍后再试');
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>我已支付');
                }
            },
            error: function() {
                alert('网络错误，请重试');
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>我已支付');
            }
        });
    });
    
    $('#btnCancelPay').click(function() {
        if (confirm('确定要取消支付吗？')) {
            $.get('/payment/cancel/' + payId, function() {
                window.location.href = '/wallet';
            });
        }
    });
});
</script>
