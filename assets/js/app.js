$(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);
    
    $('form').on('submit', function() {
        var $btn = $(this).find('button[type="submit"]');
        if ($btn.length && !$btn.hasClass('no-disable')) {
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>处理中...');
        }
    });
    
    if (typeof $.fn.tooltip === 'function') {
        $('[data-bs-toggle="tooltip"]').tooltip();
    }
    
    if (typeof $.fn.popover === 'function') {
        $('[data-bs-toggle="popover"]').popover();
    }
});

function formatDate(dateStr) {
    if (!dateStr) return '-';
    var date = new Date(dateStr);
    return date.toLocaleDateString('zh-CN') + ' ' + date.toLocaleTimeString('zh-CN', {hour: '2-digit', minute: '2-digit'});
}

function formatMoney(amount) {
    return '¥' + parseFloat(amount).toFixed(2);
}

function showToast(message, type) {
    type = type || 'info';
    var alertClass = 'alert-' + type;
    var iconClass = type === 'success' ? 'check-circle' : (type === 'danger' ? 'x-circle' : 'info-circle');
    
    var toast = $('<div class="alert ' + alertClass + ' alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">' +
        '<i class="bi bi-' + iconClass + ' me-2"></i>' + message +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
        '</div>');
    
    $('body').append(toast);
    
    setTimeout(function() {
        toast.fadeOut(function() {
            $(this).remove();
        });
    }, 3000);
}
