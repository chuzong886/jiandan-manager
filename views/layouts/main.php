<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . ' - ' . get_site_name() : get_site_name(); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <meta name="csrf-token" content="<?php echo csrf_token(); ?>">
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        .app-wrapper {
            display: flex;
            min-height: 100vh;
            background: var(--gray-50);
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
        
        .app-sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-right: 1px solid rgba(229, 231, 235, 0.5);
            z-index: 1050;
            overflow-y: auto;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
        }
        
        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            
            .app-sidebar.show {
                transform: translateX(0);
            }
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(219, 234, 254, 0.3);
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.95) 0%, rgba(37, 99, 235, 0.98) 100%);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: white;
        }
        
        .sidebar-logo {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
        }
        
        .sidebar-brand {
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .sidebar-nav {
            padding: 1.5rem 0;
        }
        
        .nav-section {
            margin-bottom: 2rem;
        }
        
        .nav-section-title {
            padding: 0 1.5rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--gray-400);
        }
        
        .nav-item {
            margin: 0.25rem 0.75rem;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1rem;
            border-radius: 6px;
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: var(--primary);
            background: rgba(219, 234, 254, 0.5);
            backdrop-filter: blur(5px);
            transform: translateX(4px);
        }
        
        .nav-link.active {
            color: white;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.25);
        }
        
        .nav-link > i {
            font-size: 1.25rem;
            margin-right: 0.75rem;
        }
        
        .nav-link > span {
            flex: 1;
        }
        
        .app-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin-left: 280px;
        }
        
        @media (max-width: 991.98px) {
            .app-main {
                margin-left: 0;
            }
        }
        
        .app-topbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(229, 231, 235, 0.5);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--gray-600);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 6px;
        }
        
        .sidebar-toggle:hover {
            background: rgba(219, 234, 254, 0.5);
            backdrop-filter: blur(5px);
            color: var(--primary);
            transform: scale(1.05);
        }
        
        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: 1.5rem;
        }
        
        .breadcrumb-nav a {
            color: var(--gray-500);
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-nav a:hover {
            color: var(--primary);
        }
        
        .breadcrumb-nav span {
            color: var(--gray-800);
            font-weight: 600;
        }
        
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .topbar-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
        }
        
        .topbar-item:hover {
            background: rgba(219, 234, 254, 0.5);
            backdrop-filter: blur(5px);
            color: var(--primary);
            transform: translateY(-1px);
        }
        
        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: var(--gray-50);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            cursor: pointer;
        }
        
        .user-dropdown:hover {
            background: var(--gray-100);
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.25rem;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 0.875rem;
        }
        
        .user-role {
            font-size: 0.75rem;
            color: var(--gray-500);
        }
        
        .app-content {
            flex: 1;
            padding: 2rem;
            background: var(--gray-50);
        }
        
        .alert {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-color: #bbf7d0;
        }
        
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }
        
        .app-footer {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-top: 1px solid rgba(229, 231, 235, 0.5);
            padding: 1.5rem 2rem;
            text-align: center;
            color: var(--gray-500);
            font-size: 0.875rem;
        }
        
        .card {
            border: 1px solid rgba(229, 231, 235, 0.5);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }
        
        .card-header {
            background: rgba(219, 234, 254, 0.5);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(219, 234, 254, 0.3);
            padding: 1.5rem;
            font-weight: 600;
            color: var(--gray-800);
            border-radius: 12px 12px 0 0;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .btn {
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.25);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-hover) 0%, #1d4ed8 100%);
            border-color: var(--primary-hover);
            color: white;
            box-shadow: 0 6px 12px rgba(59, 130, 246, 0.35);
            transform: translateY(-1px);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #16a34a 100%);
            border-color: var(--success);
            color: white;
            box-shadow: 0 4px 6px rgba(34, 197, 94, 0.25);
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            border-color: #16a34a;
            color: white;
            box-shadow: 0 6px 12px rgba(34, 197, 94, 0.35);
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            border-color: var(--danger);
            color: white;
            box-shadow: 0 4px 6px rgba(239, 68, 68, 0.25);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border-color: #dc2626;
            color: white;
            box-shadow: 0 6px 12px rgba(239, 68, 68, 0.35);
            transform: translateY(-1px);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
            border-color: var(--warning);
            color: white;
            box-shadow: 0 4px 6px rgba(245, 158, 11, 0.25);
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            border-color: #d97706;
            color: white;
            box-shadow: 0 6px 12px rgba(245, 158, 11, 0.35);
            transform: translateY(-1px);
        }
        
        .btn-info {
            background: linear-gradient(135deg, var(--info) 0%, #0891b2 100%);
            border-color: var(--info);
            color: white;
            box-shadow: 0 4px 6px rgba(6, 182, 212, 0.25);
        }
        
        .btn-info:hover {
            background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
            border-color: #0891b2;
            color: white;
            box-shadow: 0 6px 12px rgba(6, 182, 212, 0.35);
            transform: translateY(-1px);
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
            background: rgba(255, 255, 255, 0.98);
        }
        
        .table {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table thead {
            background: rgba(219, 234, 254, 0.6);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: var(--gray-800);
        }
        
        .table thead th {
            border-bottom: 2px solid rgba(219, 234, 254, 0.8);
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            border-bottom: 1px solid rgba(229, 231, 235, 0.5);
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(219, 234, 254, 0.4);
            backdrop-filter: blur(5px);
            transform: scale(1.01);
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .badge.bg-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);
        }
        
        .badge.bg-success {
            background: linear-gradient(135deg, var(--success) 0%, #16a34a 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(34, 197, 94, 0.2);
        }
        
        .badge.bg-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
        }
        
        .badge.bg-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
        }
        
        .badge.bg-info {
            background: linear-gradient(135deg, var(--info) 0%, #0891b2 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(6, 182, 212, 0.2);
        }
        
        .badge.bg-secondary {
            background: linear-gradient(135deg, var(--gray-500) 0%, var(--gray-600) 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(107, 114, 128, 0.2);
        }
        
        .badge.bg-light {
            background: rgba(243, 244, 246, 0.9);
            backdrop-filter: blur(5px);
            color: var(--gray-800);
        }
        
        .modal-content {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--white);
        }
        
        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 1.5rem;
        }
        
        .dropdown-menu {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.5rem;
            background: var(--white);
        }
        
        .dropdown-item {
            padding: 0.75rem 1rem;
            border-radius: 4px;
        }
        
        .dropdown-item:hover {
            background: var(--gray-100);
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .app-content {
                padding: 1rem;
            }
            
            .app-topbar {
                padding: 1rem;
            }
            
            .user-info {
                display: none;
            }
        }
    </style>
    <?php if (isset($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
            <link href="<?php echo $css; ?>" rel="stylesheet">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <div class="app-wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <aside class="app-sidebar" id="appSidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="bi bi-camera-video"></i>
                </div>
                <a href="<?php echo url('/'); ?>" class="sidebar-brand"><?php echo get_site_name(); ?></a>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">主菜单</div>
                    <div class="nav-item">
                        <a href="<?php echo url('/dashboard'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-speedometer2"></i>
                            <span>仪表盘</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/orders'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/orders') !== false && strpos($_SERVER['REQUEST_URI'], '/orders/calendar') === false) ? 'active' : ''; ?>">
                            <i class="bi bi-list-check"></i>
                            <span>订单管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/orders/calendar'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/orders/calendar') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-calendar3"></i>
                            <span>订单日历</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/editors'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/editors') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-people"></i>
                            <span>剪辑师列表</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/wallet'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/wallet') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-wallet2"></i>
                            <span>我的钱包</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/tickets'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/tickets') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-ticket-detailed"></i>
                            <span>工单管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/profile'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/profile') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-person"></i>
                            <span>个人资料</span>
                        </a>
                    </div>
                </div>
                
                <?php if (Auth::level() >= 4): ?>
                <div class="nav-section">
                    <div class="nav-section-title">管理中心</div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/members'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/members') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-people"></i>
                            <span>用户管理</span>
                        </a>
                    </div>
                    
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/finance'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/finance') !== false && strpos($_SERVER['REQUEST_URI'], '/admin/payment-configs') === false) ? 'active' : ''; ?>">
                            <i class="bi bi-cash-coin"></i>
                            <span>财务管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/announcements'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/announcements') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-bell"></i>
                            <span>通知管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/coupons'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/coupons') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-ticket-perforated"></i>
                            <span>优惠券管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/video-types'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/video-types') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-film"></i>
                            <span>视频类型管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/abilities'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/abilities') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-star"></i>
                            <span>能力标签管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/withdrawals'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/withdrawals') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-cash-stack"></i>
                            <span>提现管理</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/editor-applications'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/editor-applications') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-person-plus"></i>
                            <span>剪辑师申请</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/security'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/security') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-shield-check"></i>
                            <span>安全设置</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="<?php echo url('/admin/settings'); ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/settings') !== false) ? 'active' : ''; ?>">
                            <i class="bi bi-gear"></i>
                            <span>系统设置</span>
                        </a>
                    </div>
                </div>
                <?php elseif (Auth::level() == 3): ?>
                
                <?php endif; ?>
            </nav>
        </aside>
        
        <main class="app-main">
            <header class="app-topbar">
                <div class="topbar-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <nav class="breadcrumb-nav">
                        <a href="<?php echo url('/dashboard'); ?>">首页</a>
                        <i class="bi bi-chevron-right" style="font-size: 0.75rem; color: var(--gray-400);"></i>
                        <span><?php echo $title ?? '仪表盘'; ?></span>
                    </nav>
                </div>
                
                <div class="topbar-right">
                    <a href="<?php echo url('/profile'); ?>" class="topbar-item">
                        <i class="bi bi-person"></i>
                        <span>个人资料</span>
                    </a>
                    
                    <div class="dropdown">
                        <div class="user-dropdown" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                <?php echo mb_substr(Auth::user()['username'] ?? 'U', 0, 1); ?>
                            </div>
                            <div class="user-info">
                                <div class="user-name"><?php echo escape(Auth::user()['username'] ?? '用户'); ?></div>
                                <div class="user-role"><?php echo level_name(Auth::level()); ?></div>
                            </div>
                            <i class="bi bi-chevron-down" style="font-size: 0.875rem; color: var(--gray-400);"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo url('/profile'); ?>"><i class="bi bi-person"></i> 个人资料</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo url('/logout'); ?>"><i class="bi bi-box-arrow-right"></i> 退出登录</a></li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <div class="app-content">
                <?php if ($success = Session::getFlash('success')): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <?php echo escape($success); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error = Session::getFlash('error')): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?php echo escape($error); ?>
                    </div>
                <?php endif; ?>

                <?php echo $content; ?>
            </div>
            
            <footer class="app-footer">
                &copy; <?php echo date('Y'); ?> <?php echo get_site_name(); ?> - 订单排单管理系统 v<?php echo APP_VERSION; ?>
            </footer>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('appSidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        });
        
        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            document.getElementById('appSidebar').classList.remove('show');
            document.getElementById('sidebarOverlay').classList.remove('show');
        });
    </script>
    <?php if (isset($extraJs)): ?>
        <?php foreach ($extraJs as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
