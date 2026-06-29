<?php
$title = '优惠券管理';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-ticket-perforated me-2"></i>优惠券管理</h4>
    <a href="<?= url('/admin/coupons/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>添加优惠券
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>代码</th>
                        <th>名称</th>
                        <th>类型</th>
                        <th>优惠</th>
                        <th>使用情况</th>
                        <th>有效期</th>
                        <th>状态</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($coupons)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">暂无优惠券</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($coupons as $coupon): ?>
                        <tr>
                            <td><code><?= escape($coupon['code']) ?></code></td>
                            <td><?= escape($coupon['name']) ?></td>
                            <td><?= $coupon['type'] === 'fixed' ? '固定金额' : '百分比' ?></td>
                            <td>
                                <?php if ($coupon['type'] === 'fixed'): ?>
                                    <?= format_money($coupon['value']) ?>
                                <?php else: ?>
                                    <?= $coupon['value'] ?>%
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $coupon['used_count'] ?>
                                <?php if ($coupon['usage_limit']): ?>
                                    / <?= $coupon['usage_limit'] ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($coupon['expire_at']): ?>
                                    <?= format_date($coupon['expire_at'], 'Y-m-d') ?>
                                <?php else: ?>
                                    <span class="text-muted">永久</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $coupon['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= $coupon['status'] === 'active' ? '启用' : '禁用' ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= url('/admin/coupons/' . $coupon['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="<?= $coupon['id'] ?>">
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

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.btn-delete').click(function() {
        if (!confirm('确定要删除这个优惠券吗？')) return;
        
        var btn = $(this);
        var id = btn.data('id');
        
        btn.prop('disabled', true);
        
        $.ajax({
            url: baseUrl + '/admin/coupons/' + id + '/delete',
            type: 'POST',
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    btn.closest('tr').fadeOut();
                } else {
                    alert(res.message || '删除失败');
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                alert('请求失败');
                btn.prop('disabled', false);
            }
        });
    });
});
</script>
