<?php
$title = '支付配置管理';
?>

<style>
.payment-config-header {
    background: var(--primary);
    color: white;
    padding: 2rem;
    border-radius: 8px;
    margin-bottom: 2rem;
    border: 1px solid var(--primary);
}

.payment-config-header h5 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.payment-config-header .subtitle {
    opacity: 0.9;
    font-size: 0.95rem;
}

.payment-config-card {
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--white);
    margin-bottom: 1.5rem;
}

.payment-config-card .card-header {
    background: var(--gray-50);
    border: none;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.payment-config-card .card-header h5 {
    font-weight: 600;
    color: var(--gray-800);
    margin: 0;
}

.payment-config-card .card-body {
    padding: 1.5rem;
}

.payment-tabs {
    border: none;
    margin-bottom: 2rem;
}

.payment-tabs .nav-link {
    border: 1px solid var(--border-color);
    padding: 0.75rem 1.5rem;
    border-radius: 6px;
    font-weight: 500;
    color: var(--gray-600);
    margin-right: 0.5rem;
}

.payment-tabs .nav-link:hover {
    background: var(--gray-100);
    color: var(--primary);
}

.payment-tabs .nav-link.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

.payment-tabs .nav-link i {
    font-size: 1.2rem;
}

.form-label {
    font-weight: 500;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
}

.form-control {
    border-radius: 6px;
    border: 1px solid var(--border-color);
    padding: 0.625rem 0.875rem;
}

.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
}

.form-check-input {
    width: 3rem;
    height: 1.5rem;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: var(--primary);
    border-color: var(--primary);
}

.btn-save-config {
    padding: 0.625rem 1.25rem;
    border-radius: 6px;
    font-weight: 500;
    border: none;
    background: var(--primary);
    color: white;
}

.btn-save-config:hover {
    background: var(--primary-hover);
    color: white;
}

.btn-test-config {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    border: 1px solid var(--primary);
    background: white;
    color: var(--primary);
}

.btn-test-config:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

.info-card {
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--white);
    overflow: hidden;
}

.info-card .card-header {
    background: var(--gray-50);
    border: none;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.info-card .card-header h5 {
    font-weight: 600;
    color: var(--gray-800);
    margin: 0;
}

.info-card .card-body {
    padding: 1.5rem;
}

.info-card h6 {
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 1rem;
}

.info-card ul {
    padding-left: 1.5rem;
    color: var(--gray-600);
    line-height: 1.8;
}

.info-card li {
    margin-bottom: 0.5rem;
}
</style>

<div class="payment-config-header">
    <h5><i class="bi bi-credit-card me-2"></i>支付配置管理</h5>
    <div class="subtitle">配置微信支付和支付宝接口参数</div>
</div>

<div class="row">
    <div class="col-12">
        <div class="payment-config-card">
            <div class="card-header">
                <h5><i class="bi bi-gear me-2"></i>支付接口配置</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs payment-tabs" id="paymentTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="wechat-tab" data-bs-toggle="tab" data-bs-target="#wechat" type="button">
                            <i class="bi bi-wechat me-1"></i>微信支付
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="alipay-tab" data-bs-toggle="tab" data-bs-target="#alipay" type="button">
                            <i class="bi bi-alipay me-1"></i>支付宝
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content" id="paymentTabContent">
                    <?php foreach ($configs as $config): ?>
                    <div class="tab-pane fade <?= $config['pay_type'] === 'wechat' ? 'show active' : '' ?>" id="<?= $config['pay_type'] ?>" role="tabpanel">
                        <form id="<?= $config['pay_type'] ?>Form" class="payment-config-form">
                            <input type="hidden" name="pay_type" value="<?= $config['pay_type'] ?>">
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_enabled" id="<?= $config['pay_type'] ?>_enabled" <?= $config['is_enabled'] ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold" for="<?= $config['pay_type'] ?>_enabled">
                                            启用<?= $config['pay_type'] === 'wechat' ? '微信' : '支付宝' ?>支付
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="button" class="btn btn-test-config test-config" data-type="<?= $config['pay_type'] ?>">
                                        <i class="bi bi-check-circle me-1"></i>测试配置
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">应用ID <span class="text-danger">*</span></label>
                                <input type="text" name="app_id" class="form-control" value="<?= escape($config['app_id']) ?>" required>
                                <small class="text-muted">
                                    <?= $config['pay_type'] === 'wechat' ? '微信开放平台APPID或公众号AppID' : '支付宝应用ID' ?>
                                </small>
                            </div>
                            
                            <?php if ($config['pay_type'] === 'wechat'): ?>
                            <div class="mb-3">
                                <label class="form-label">商户号 <span class="text-danger">*</span></label>
                                <input type="text" name="mch_id" class="form-control" value="<?= escape($config['mch_id']) ?>" required>
                                <small class="text-muted">微信支付商户号（mchid）</small>
                            </div>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">API密钥 <span class="text-danger">*</span></label>
                                <input type="password" name="api_key" class="form-control" value="<?= escape($config['api_key']) ?>" required>
                                <small class="text-muted">
                                    <?= $config['pay_type'] === 'wechat' ? '微信支付APIv3密钥（32位）' : '支付宝应用私钥' ?>
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">证书路径</label>
                                <input type="text" name="cert_path" class="form-control" value="<?= escape($config['cert_path']) ?>" placeholder="证书文件路径">
                                <small class="text-muted">
                                    <?= $config['pay_type'] === 'wechat' ? '微信支付证书序列号' : '可选' ?>
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">私钥路径</label>
                                <input type="text" name="key_path" class="form-control" value="<?= escape($config['key_path']) ?>" placeholder="私钥文件路径">
                                <small class="text-muted">可选，用于签名</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">公钥路径</label>
                                <input type="text" name="public_key_path" class="form-control" value="<?= escape($config['public_key_path']) ?>" placeholder="公钥文件路径">
                                <small class="text-muted">可选，用于验证回调签名</small>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">回调地址 <span class="text-danger">*</span></label>
                                <input type="text" name="notify_url" class="form-control" value="<?= escape($config['notify_url']) ?>" required>
                                <small class="text-muted">
                                    <?= $config['pay_type'] === 'wechat' ? url('/payment/notify/wechat') : url('/payment/notify/alipay') ?>
                                </small>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-save-config">
                                    <i class="bi bi-save me-1"></i>保存配置
                                </button>
                            </div>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="info-card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle me-2"></i>配置说明</h5>
            </div>
            <div class="card-body">
                <h6><i class="bi bi-wechat me-1"></i>微信支付配置</h6>
                <ul class="mb-4">
                    <li>应用ID：在微信开放平台或微信公众平台获取</li>
                    <li>商户号：在微信支付商户平台获取</li>
                    <li>API密钥：在微信支付商户平台设置APIv3密钥（32位）</li>
                    <li>证书序列号：在微信支付商户平台下载证书后获取</li>
                    <li>回调地址：系统自动生成，请确保服务器可以接收POST请求</li>
                </ul>
                
                <h6><i class="bi bi-alipay me-1"></i>支付宝配置</h6>
                <ul>
                    <li>应用ID：在支付宝开放平台创建应用后获取</li>
                    <li>应用私钥：使用支付宝提供的工具生成密钥对</li>
                    <li>支付宝公钥：在开放平台上传应用公钥后获取</li>
                    <li>回调地址：系统自动生成，请确保服务器可以接收POST请求</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $('.payment-config-form').submit(function(e) {
        e.preventDefault();
        
        var form = $(this);
        var payType = form.find('input[name="pay_type"]').val();
        var btn = form.find('button[type="submit"]');
        
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>保存中...');
        
        $.ajax({
            url: '/admin/payment-configs/' + payType,
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                } else {
                    alert(res.message || '保存失败');
                }
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>保存配置');
            },
            error: function() {
                alert('网络错误，请重试');
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>保存配置');
            }
        });
    });
    
    $('.test-config').click(function() {
        var payType = $(this).data('type');
        var btn = $(this);
        
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>测试中...');
        
        $.ajax({
            url: '/admin/payment-configs/test/' + payType,
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                } else {
                    alert(res.message + '\n' + (res.errors ? res.errors.join('\n') : ''));
                }
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>测试配置');
            },
            error: function() {
                alert('网络错误，请重试');
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>测试配置');
            }
        });
    });
});
</script>
