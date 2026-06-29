<?php
$title = '站点设置';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-gear me-2"></i>站点设置</h4>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">基本设置</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo url('/admin/settings/update'); ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            
            <div class="mb-4">
                <label for="site_name" class="form-label fw-bold">站点名称</label>
                <input type="text" id="site_name" name="site_name" class="form-control" 
                       value="<?php echo escape($settings['site_name'] ?? '订单排单管理系统'); ?>" required>
                <div class="form-text">设置网站的显示名称，将在页面标题和导航栏中显示</div>
            </div>
            
            <div class="mb-4">
                <label for="site_icon" class="form-label fw-bold">站点图标</label>
                <div class="mb-2">
                    <?php if (!empty($settings['site_icon'])): ?>
                        <img src="<?php echo $settings['site_icon']; ?>" alt="当前站点图标" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                        <p class="text-muted mt-1">当前图标</p>
                    <?php else: ?>
                        <p class="text-muted">暂无站点图标</p>
                    <?php endif; ?>
                </div>
                <input type="file" id="site_icon" name="site_icon" class="form-control" accept="image/*">
                <div class="form-text">上传网站图标，建议尺寸为 32x32 或 64x64 像素的 PNG 或 ICO 文件</div>
            </div>
            
            <div class="mb-4">
                <label for="home_html" class="form-label fw-bold">首页自定义内容</label>
                <textarea id="home_html" name="home_html" class="form-control" rows="15" 
                          placeholder="输入自定义HTML代码，例如：&#10;<div class='hero-section'>&#10;  <h1>欢迎来到我们的平台</h1>&#10;  <p>这里是您的自定义内容</p>&#10;</div>&#10;<div class='features'>&#10;  <div class='feature-card'>&#10;    <h3>功能一</h3>&#10;    <p>功能描述</p>&#10;  </div>&#10;</div>"><?php echo escape($settings['home_html'] ?? ''); ?></textarea>
                <div class="form-text">输入自定义HTML代码，将替换首页原有内容。支持所有标准HTML标签和属性。留空则显示默认主页。</div>
            </div>
            
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">保存设置</button>
            </div>
        </form>
        
        <hr class="my-4">
        <div class="d-flex justify-content-start">
            <form action="<?php echo url('/admin/settings/reset-home'); ?>" method="POST" onsubmit="return confirm('确定要重置为默认主页吗？<?php if (!empty($settings['home_html'])): ?>当前自定义内容将被清除。<?php endif; ?>');">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <button type="submit" class="btn btn-outline-warning">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>重置为默认主页
                </button>
            </form>
        </div>
    </div>
</div>
