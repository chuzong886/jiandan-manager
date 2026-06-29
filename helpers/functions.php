<?php

function format_date($date, $format = 'Y-m-d H:i') {
    if (empty($date) || $date === '0000-00-00 00:00:00') {
        return '-';
    }
    return date($format, strtotime($date));
}

function format_money($amount) {
    return '¥' . number_format($amount, 2);
}

function truncate($string, $length = 100, $suffix = '...') {
    if (mb_strlen($string) <= $length) {
        return $string;
    }
    return mb_substr($string, 0, $length) . $suffix;
}

function level_name($level) {
    $levels = [
        1 => '会员',
        2 => '高级会员',
        3 => '剪辑师',
        4 => '审核财务管理',
        5 => '总管理'
    ];
    return $levels[$level] ?? '未知';
}

function level_class($level) {
    $classes = [
        1 => 'bg-secondary',
        2 => '',
        3 => 'bg-info',
        4 => 'bg-danger',
        5 => 'bg-danger'
    ];
    return $classes[$level] ?? 'bg-secondary';
}

function level_style($level) {
    $styles = [
        2 => 'background-color: #1a0a00; color: #ffd700; border: 1px solid #ffd700;'
    ];
    return $styles[$level] ?? '';
}

function order_status_name($status) {
    $statuses = [
        'pending' => '待接单',
        'accepted' => '已接单',
        'in_progress' => '进行中',
        'completed' => '已完成',
        'cancelled' => '已取消',
        'revision' => '整改中'
    ];
    return $statuses[$status] ?? '未知';
}

function order_status_class($status) {
    $classes = [
        'pending' => 'warning',
        'accepted' => 'info',
        'in_progress' => 'primary',
        'completed' => 'success',
        'cancelled' => 'danger',
        'revision' => 'secondary'
    ];
    return $classes[$status] ?? 'secondary';
}

function generate_order_no() {
    return 'ORD' . date('YmdHis') . rand(1000, 9999);
}

function is_ajax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function get_client_ip() {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($ips[0]);
    }
    
    return filter_var($ip, FILTER_VALIDATE_IP) ?: '0.0.0.0';
}

function safe_filename($filename) {
    $info = pathinfo($filename);
    $name = preg_replace('/[^a-zA-Z0-9_-]/', '', $info['filename']);
    $ext = preg_replace('/[^a-zA-Z0-9]/', '', $info['extension'] ?? '');
    return $name . '.' . $ext;
}

function time_ago($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return '刚刚';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . '分钟前';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . '小时前';
    } elseif ($diff < 2592000) {
        return floor($diff / 86400) . '天前';
    } else {
        return date('Y-m-d', $time);
    }
}

function calendar_date_format($date) {
    return date('Y-m-d', strtotime($date));
}

function get_dates_between($start, $end) {
    $dates = [];
    $current = strtotime($start);
    $end = strtotime($end);
    
    while ($current <= $end) {
        $dates[] = date('Y-m-d', $current);
        $current = strtotime('+1 day', $current);
    }
    
    return $dates;
}
