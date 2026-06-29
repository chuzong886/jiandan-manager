<?php
$title = '剪辑师申请审核';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-person-badge me-2"></i>剪辑师申请审核</h4>
    <?php if ($pendingCount > 0): ?>
    <span class="badge bg-warning text-dark">待审核: <?= $pendingCount ?></span>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link <?= empty($status) ? 'active' : '' ?>" href="<?= url('/admin/editor-applications') ?>">
                    全部
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $status === 'pending' ? 'active' : '' ?>" href="<?= url('/admin/editor-applications?status=pending') ?>">
                    待审核
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $status === 'approved' ? 'active' : '' ?>" href="<?= url('/admin/editor-applications?status=approved') ?>">
                    已通过
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $status === 'rejected' ? 'active' : '' ?>" href="<?= url('/admin/editor-applications?status=rejected') ?>">
                    已拒绝
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>申请人</th>
                        <th>姓名</th>
                        <th>手机号</th>
                        <th>提交时间</th>
                        <th>状态</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($applications)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">暂无申请记录</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>
                                <strong><?= escape($app['username']) ?></strong>
                                <br>
                                <small class="text-muted"><?= escape($app['email']) ?></small>
                            </td>
                            <td><?= escape($app['name']) ?></td>
                            <td><?= escape($app['phone']) ?></td>
                            <td><?= format_date($app['created_at']) ?></td>
                            <td>
                                <?php if ($app['status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark">待审核</span>
                                <?php elseif ($app['status'] === 'approved'): ?>
                                    <span class="badge bg-success">已通过</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">已拒绝</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary btn-view-application" 
                                        data-id="<?= $app['id'] ?>" title="查看详情">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php if ($app['status'] === 'pending'): ?>
                                <button type="button" class="btn btn-sm btn-outline-success btn-approve-application" 
                                        data-id="<?= $app['id'] ?>" title="通过">
                                    <i class="bi bi-check"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-reject-application" 
                                        data-id="<?= $app['id'] ?>" title="拒绝">
                                    <i class="bi bi-x"></i>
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
    <div class="card-footer">
        <nav>
            <ul class="pagination justify-content-center mb-0">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= url('/admin/editor-applications?page=' . ($page - 1) . ($status ? '&status=' . $status : '')) ?>">上一页</a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= url('/admin/editor-applications?page=' . $i . ($status ? '&status=' . $status : '')) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $lastPage): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= url('/admin/editor-applications?page=' . ($page + 1) . ($status ? '&status=' . $status : '')) ?>">下一页</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="applicationDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-badge me-2"></i>申请详情</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="applicationDetailContent">
            </div>
            <div class="modal-footer" id="applicationDetailFooter">
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    var baseUrl = window.location.pathname.indexOf('/index.php') !== -1 ? '/index.php' : '';
    
    $('.btn-view-application').click(function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: baseUrl + '/admin/editor-applications/' + id,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    var data = res.data;
                    var html = '<div class="row">' +
                        '<div class="col-md-6 mb-3"><strong>申请人：</strong>' + (data.username || '-') + '</div>' +
                        '<div class="col-md-6 mb-3"><strong>邮箱：</strong>' + (data.email || '-') + '</div>' +
                        '<div class="col-md-6 mb-3"><strong>姓名：</strong>' + (data.name || '-') + '</div>' +
                        '<div class="col-md-6 mb-3"><strong>手机号：</strong>' + (data.phone || '-') + '</div>' +
                        '<div class="col-12 mb-3"><strong>住址：</strong>' + (data.address || '-') + '</div>' +
                        '<div class="col-12 mb-3"><strong>自我介绍：</strong><br>' + (data.introduction || '-') + '</div>' +
                        '<div class="col-12 mb-3"><strong>作品链接：</strong><br><a href="' + (data.portfolio_url || '#') + '" target="_blank">' + (data.portfolio_url || '-') + '</a></div>' +
                        '<div class="col-md-6 mb-3"><strong>提交时间：</strong>' + data.created_at + '</div>' +
                        '<div class="col-md-6 mb-3"><strong>状态：</strong>';
                    
                    if (data.status === 'pending') {
                        html += '<span class="badge bg-warning text-dark">待审核</span>';
                    } else if (data.status === 'approved') {
                        html += '<span class="badge bg-success">已通过</span>';
                    } else {
                        html += '<span class="badge bg-danger">已拒绝</span>';
                    }
                    
                    html += '</div>';
                    
                    if (data.reviewed_at) {
                        html += '<div class="col-md-6 mb-3"><strong>审核时间：</strong>' + data.reviewed_at + '</div>';
                    }
                    
                    if (data.reject_reason) {
                        html += '<div class="col-12 mb-3"><strong>拒绝原因：</strong>' + data.reject_reason + '</div>';
                    }
                    
                    html += '</div>';
                    
                    $('#applicationDetailContent').html(html);
                    
                    var footerHtml = '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">关闭</button>';
                    
                    if (data.status === 'pending') {
                        footerHtml = '<button type="button" class="btn btn-danger btn-modal-reject" data-id="' + data.id + '">拒绝</button>' +
                                     '<button type="button" class="btn btn-success btn-modal-approve" data-id="' + data.id + '">通过</button>' +
                                     '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">关闭</button>';
                    }
                    
                    $('#applicationDetailFooter').html(footerHtml);
                    $('#applicationDetailModal').modal('show');
                } else {
                    alert(res.message);
                }
            }
        });
    });
    
    $(document).on('click', '.btn-modal-approve, .btn-approve-application', function() {
        if (!confirm('确定要通过该申请吗？通过后用户将成为剪辑师。')) return;
        
        var id = $(this).data('id');
        
        $.ajax({
            url: baseUrl + '/admin/editor-applications/' + id + '/approve',
            type: 'POST',
            data: { csrf_token: '<?= csrf_token() ?>' },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    });
    
    $(document).on('click', '.btn-modal-reject, .btn-reject-application', function() {
        var reason = prompt('请输入拒绝原因：');
        if (reason === null) return;
        
        var id = $(this).data('id');
        
        $.ajax({
            url: baseUrl + '/admin/editor-applications/' + id + '/reject',
            type: 'POST',
            data: { 
                csrf_token: '<?= csrf_token() ?>',
                reason: reason
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    });
});
</script>
