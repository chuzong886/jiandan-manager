<?php
$homeHtml = '';
$siteName = '视频剪辑服务平台';

if (function_exists('get_setting')) {
    $homeHtml = get_setting('home_html');
}

if (function_exists('get_site_name')) {
    $siteName = get_site_name();
}
?>
<?php if (!empty($homeHtml)): ?>
    <?php echo $homeHtml; ?>
<?php else: ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteName); ?> - 专业视频剪辑服务平台</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-blue: #0066CC;
            --light-blue: #E6F3FF;
            --medium-blue: #3399FF;
            --dark-blue: #004C99;
            --white: #FFFFFF;
            --gray-100: #F5F7FA;
            --gray-200: #E8ECF1;
            --gray-600: #6B7280;
            --gray-800: #1F2937;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'PingFang SC', 'Hiragino Sans GB', 'Microsoft YaHei', sans-serif;
            background-color: var(--white);
            color: var(--gray-800);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 0.7rem 0;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.4rem;
            color: var(--gray-800) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-brand i {
            font-size: 1.6rem;
            color: var(--primary-blue);
        }

        .nav-link {
            color: var(--gray-600) !important;
            font-weight: 500;
            margin: 0 0.8rem;
            position: relative;
            transition: color 0.2s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-blue);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .nav-link:hover {
            color: var(--primary-blue) !important;
        }

        .btn-primary {
            background: var(--primary-blue);
            border: none;
            padding: 0.6rem 1.8rem;
            font-weight: 500;
            border-radius: 4px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 102, 204, 0.3);
        }

        .btn-outline-primary {
            color: var(--primary-blue);
            border-color: var(--primary-blue);
            padding: 0.6rem 1.8rem;
            font-weight: 500;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--light-blue);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 102, 204, 0.2);
        }

        .hero-section {
            padding: 8rem 0 6rem;
            background: linear-gradient(180deg, var(--white) 0%, var(--gray-100) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -10%;
            right: -5%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0, 102, 204, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -10%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(51, 153, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .hero-content {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            line-height: 1.3;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        .hero-title .highlight {
            color: var(--primary-blue);
            position: relative;
            display: inline-block;
        }

        .hero-title .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: rgba(0, 102, 204, 0.2);
            z-index: -1;
            animation: slideIn 1s ease forwards;
            animation-delay: 0.5s;
        }

        @keyframes slideIn {
            from { width: 0; }
            to { width: 100%; }
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--gray-600);
            margin-bottom: 3rem;
            font-weight: 400;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.2s forwards;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 4rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.4s forwards;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 4rem;
            padding-top: 3rem;
            border-top: 1px solid var(--gray-200);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.6s forwards;
        }

        .stat-item {
            text-align: center;
            position: relative;
        }

        .stat-item::before {
            content: '';
            position: absolute;
            top: 50%;
            left: -2rem;
            width: 1px;
            height: 60px;
            background: var(--gray-200);
            transform: translateY(-50%);
        }

        .stat-item:first-child::before {
            display: none;
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--primary-blue);
            line-height: 1;
            margin-bottom: 0.5rem;
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .stat-item:hover .stat-number {
            transform: scale(1.1);
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .feature-section {
            padding: 8rem 0;
            background: var(--white);
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 5rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .section-header.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .section-tag {
            display: inline-block;
            background: var(--light-blue);
            color: var(--primary-blue);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            color: var(--gray-600);
            font-size: 1.15rem;
            line-height: 1.7;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 2.5rem;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
            transform: translateY(30px);
        }

        .feature-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .feature-card:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 15px 50px rgba(0, 102, 204, 0.15);
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--light-blue), var(--white));
            color: var(--primary-blue);
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: rotateY(180deg);
            background: var(--primary-blue);
            color: white;
        }

        .feature-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 1rem;
        }

        .feature-description {
            color: var(--gray-600);
            line-height: 1.8;
            font-size: 0.95rem;
        }

        .process-section {
            padding: 8rem 0;
            background: var(--gray-100);
            position: relative;
            overflow: hidden;
        }

        .process-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 200px;
            background: linear-gradient(180deg, var(--white) 0%, transparent 100%);
        }

        .process-step {
            text-align: center;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
        }

        .process-step.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .process-step::after {
            content: '';
            position: absolute;
            top: 50px;
            right: -50%;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--light-blue));
            z-index: 0;
        }

        .process-step:last-child::after {
            display: none;
        }

        .step-number {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--white);
            color: var(--primary-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0 auto 1.5rem;
            border: 4px solid var(--light-blue);
            position: relative;
            z-index: 1;
            transition: all 0.4s ease;
            box-shadow: 0 5px 20px rgba(0, 102, 204, 0.15);
        }

        .process-step:hover .step-number {
            transform: scale(1.1) rotate(360deg);
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .step-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.8rem;
        }

        .step-description {
            color: var(--gray-600);
            font-size: 0.95rem;
        }

        .showcase-section {
            padding: 8rem 0;
            background: var(--white);
        }

        .showcase-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(30px);
        }

        .showcase-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .showcase-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        .showcase-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .showcase-card:hover .showcase-image {
            transform: scale(1.05);
        }

        .showcase-content {
            padding: 2rem;
        }

        .showcase-tag {
            display: inline-block;
            background: var(--light-blue);
            color: var(--primary-blue);
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .showcase-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.8rem;
        }

        .showcase-description {
            color: var(--gray-600);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .testimonial-section {
            padding: 8rem 0;
            background: var(--white);
        }

        .testimonial-card {
            background: var(--gray-100);
            border-radius: 16px;
            padding: 2.5rem;
            position: relative;
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(30px);
        }

        .testimonial-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 20px;
            left: 30px;
            font-size: 5rem;
            color: var(--light-blue);
            font-family: Georgia, serif;
            line-height: 1;
            opacity: 0.5;
        }

        .testimonial-content {
            font-size: 1.05rem;
            color: var(--gray-800);
            line-height: 1.8;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--light-blue);
        }

        .testimonial-info h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.2rem;
        }

        .testimonial-info p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin: 0;
        }

        .faq-section {
            padding: 8rem 0;
            background: var(--gray-100);
        }

        .accordion-item {
            border: 1px solid var(--gray-200);
            border-radius: 12px !important;
            margin-bottom: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .accordion-item:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .accordion-button {
            font-weight: 600;
            color: var(--gray-800);
            padding: 1.5rem;
            background: var(--white);
            transition: all 0.3s ease;
        }

        .accordion-button:not(.collapsed) {
            background: var(--light-blue);
            color: var(--primary-blue);
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .accordion-body {
            padding: 1.5rem;
            color: var(--gray-600);
            line-height: 1.8;
        }

        .cta-section {
            padding: 7rem 0;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 10s ease-in-out infinite;
        }

        .cta-content {
            text-align: center;
            color: white;
            position: relative;
            z-index: 1;
        }

        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        .cta-subtitle {
            font-size: 1.3rem;
            margin-bottom: 3rem;
            opacity: 0.95;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.2s forwards;
        }

        .cta-button {
            background: white;
            color: var(--primary-blue);
            padding: 1.2rem 3.5rem;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.4s forwards;
        }

        .cta-button:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        footer {
            background: var(--gray-800);
            color: var(--gray-600);
            padding: 5rem 0 2rem;
        }

        .footer-brand {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.3s ease;
        }

        .footer-brand:hover {
            transform: scale(1.05);
        }

        .footer-brand i {
            color: var(--primary-blue);
        }

        .footer-description {
            color: var(--gray-600);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .footer-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--white);
        }

        .footer-link {
            color: var(--gray-600);
            display: block;
            margin-bottom: 0.8rem;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            position: relative;
            padding-left: 1.5rem;
        }

        .footer-link::before {
            content: '→';
            position: absolute;
            left: 0;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            color: var(--white);
            padding-left: 2rem;
        }

        .footer-link:hover::before {
            opacity: 1;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 4rem;
            padding-top: 2rem;
            text-align: center;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .hero-section {
                padding: 7rem 0 5rem;
            }

            .hero-stats {
                gap: 2rem;
                flex-wrap: wrap;
            }

            .stat-item::before {
                display: none;
            }

            .process-step::after {
                display: none;
            }

            .step-number {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .hero-stats {
                flex-direction: column;
                gap: 2rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .cta-title {
                font-size: 2.2rem;
            }

            .feature-card {
                padding: 2rem;
            }

            .testimonial-card {
                padding: 2rem;
            }
        }

        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            z-index: 10;
        }

        .scroll-indicator i {
            font-size: 2rem;
            color: var(--primary-blue);
            opacity: 0.6;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo url('/'); ?>">
                <i class="bi bi-camera-video"></i>
                <?php echo htmlspecialchars($siteName); ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">产品优势</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#process">服务流程</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#showcase">案例展示</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">客户评价</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq">常见问题</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo url('/premium'); ?>">会员服务</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo url('/login'); ?>">登录</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary" href="<?php echo url('/register'); ?>">免费注册</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    专业视频剪辑服务平台<br>
                    <span class="highlight">让您的作品更出色</span>
                </h1>
                <p class="hero-subtitle">
                    汇聚优质剪辑师资源，提供高效便捷的视频剪辑服务。无论是短视频、宣传片还是Vlog，我们都能帮您完美呈现。
                </p>
                <div class="hero-buttons">
                    <a href="<?php echo url('/register'); ?>" class="btn btn-primary btn-lg">
                        立即开始
                    </a>
                    <a href="#features" class="btn btn-outline-primary btn-lg">
                        了解更多
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">专业剪辑师</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">10000+</div>
                        <div class="stat-label">完成订单</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">好评率</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">在线支持</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <i class="bi bi-chevron-down"></i>
        </div>
    </section>

    <section class="feature-section" id="features">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">为什么选择我们</span>
                <h2 class="section-title">产品优势</h2>
                <p class="section-subtitle">为您提供最优质的视频剪辑服务体验，助力您的创作之路</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3 class="feature-title">专业剪辑师团队</h3>
                        <p class="feature-description">
                            严格筛选的专业剪辑师，丰富的剪辑经验，为您的视频量身定制最佳方案，确保作品质量。
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="feature-title">资金安全保障</h3>
                        <p class="feature-description">
                            平台托管资金，订单完成后才结算给剪辑师，保障双方权益，让交易更安全。
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h3 class="feature-title">高效交付</h3>
                        <p class="feature-description">
                            标准化的工作流程，确保按时按质完成订单，让您的项目顺利推进，节省宝贵时间。
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <h3 class="feature-title">实时沟通</h3>
                        <p class="feature-description">
                            订单内实时沟通功能，随时与剪辑师交流想法，确保作品符合您的预期和需求。
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h3 class="feature-title">灵活修改</h3>
                        <p class="feature-description">
                            提供多次修改机会，直到您满意为止，确保最终成品完美呈现您的创意。
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-star"></i>
                        </div>
                        <h3 class="feature-title">会员特权</h3>
                        <p class="feature-description">
                            高级会员享受更多专属特权，委托指定剪辑师，享受优惠价格，提升服务体验。
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="process-section" id="process">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">简单四步</span>
                <h2 class="section-title">服务流程</h2>
                <p class="section-subtitle">轻松完成视频剪辑委托，让专业的人做专业的事</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h3 class="step-title">发布需求</h3>
                        <p class="step-description">填写视频要求，上传素材，选择剪辑类型</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h3 class="step-title">接单报价</h3>
                        <p class="step-description">专业剪辑师接单，提供报价和完成时间</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h3 class="step-title">确认制作</h3>
                        <p class="step-description">确认价格和剪辑师，支付托管资金</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h3 class="step-title">交付完成</h3>
                        <p class="step-description">剪辑师完成作品，您确认后结算</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="showcase-section" id="showcase">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">案例展示</span>
                <h2 class="section-title">优秀作品</h2>
                <p class="section-subtitle">看看我们的剪辑师都创作了哪些精彩作品</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="showcase-card">
                        <img src="https://images.unsplash.com/photo-1536240478700-b869070f9279?w=600&h=400&fit=crop" alt="短视频剪辑" class="showcase-image">
                        <div class="showcase-content">
                            <span class="showcase-tag">短视频</span>
                            <h3 class="showcase-title">抖音短视频剪辑</h3>
                            <p class="showcase-description">专业的短视频剪辑服务，包括节奏把控、特效添加、字幕制作等，让您的视频在平台上脱颖而出。</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="showcase-card">
                        <img src="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=600&h=400&fit=crop" alt="企业宣传片" class="showcase-image">
                        <div class="showcase-content">
                            <span class="showcase-tag">宣传片</span>
                            <h3 class="showcase-title">企业宣传片制作</h3>
                            <p class="showcase-description">高端企业宣传片制作，展现企业形象和产品特色，提升品牌影响力和市场竞争力。</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="showcase-card">
                        <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?w=600&h=400&fit=crop" alt="Vlog剪辑" class="showcase-image">
                        <div class="showcase-content">
                            <span class="showcase-tag">Vlog</span>
                            <h3 class="showcase-title">个人Vlog剪辑</h3>
                            <p class="showcase-description">精心剪辑的个人Vlog，记录生活点滴，添加背景音乐和转场效果，让视频更具观赏性。</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonial-section" id="testimonials">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">客户见证</span>
                <h2 class="section-title">客户评价</h2>
                <p class="section-subtitle">听听我们的客户怎么说</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <p class="testimonial-content">
                            "平台的服务非常专业，剪辑师的技术水平很高，沟通也很顺畅。我的短视频项目按时完成，效果超出预期，强烈推荐！"
                        </p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd72219f3?w=100&h=100&fit=crop&crop=face" alt="李明" class="testimonial-avatar">
                            <div class="testimonial-info">
                                <h4>李明</h4>
                                <p>短视频创作者</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <p class="testimonial-content">
                            "作为企业客户，我们对视频质量要求很高。这个平台的剪辑师团队完全满足了我们的需求，宣传片制作得非常出色。"
                        </p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face" alt="王芳" class="testimonial-avatar">
                            <div class="testimonial-info">
                                <h4>王芳</h4>
                                <p>企业市场部经理</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <p class="testimonial-content">
                            "第一次使用这个平台，体验非常好。界面简洁易用，客服响应及时，最重要的是价格合理，性价比很高。"
                        </p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face" alt="张伟" class="testimonial-avatar">
                            <div class="testimonial-info">
                                <h4>张伟</h4>
                                <p>Vlog博主</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section" id="faq">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">常见问题</span>
                <h2 class="section-title">FAQ</h2>
                <p class="section-subtitle">您可能关心的问题</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    如何发布剪辑需求？
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    注册登录后，点击"发布订单"，填写视频类型、要求、截止时间等信息，上传素材即可发布需求。平台会根据您的需求匹配合适的剪辑师。
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    资金安全如何保障？
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    平台采用资金托管模式，用户支付的款项会先托管在平台，待订单完成并确认满意后，才会结算给剪辑师。这样可以保障双方权益，避免交易风险。
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    剪辑师如何接单？
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    成为认证剪辑师后，可以在订单大厅浏览所有待接订单。选择适合自己能力的订单，提交报价和预计完成时间，等待用户确认即可。
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    如何成为剪辑师？
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    注册账号后，在个人资料中申请成为剪辑师。提交您的作品集、擅长领域等信息，等待平台审核通过后即可开始接单。
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    支持哪些支付方式？
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    平台支持微信支付和支付宝两种支付方式，用户可以根据自己的喜好选择合适的支付方式。充值和支付订单都非常方便快捷。
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h1 class="cta-title">准备好开始了吗？</h1>
                <p class="cta-subtitle">立即加入我们，体验专业高效的视频剪辑服务</p>
                <a href="<?php echo url('/register'); ?>" class="cta-button">
                    免费注册
                </a>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">
                        <i class="bi bi-camera-video"></i>
                        <?php echo htmlspecialchars($siteName); ?>
                    </div>
                    <p class="footer-description">
                        专业的视频剪辑服务平台，汇聚优质剪辑师资源，为您提供高效便捷的视频剪辑服务。无论是短视频、宣传片还是Vlog，我们都能帮您完美呈现。
                    </p>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h4 class="footer-title">快速链接</h4>
                    <a href="#features" class="footer-link">产品优势</a>
                    <a href="#process" class="footer-link">服务流程</a>
                    <a href="#showcase" class="footer-link">案例展示</a>
                    <a href="#testimonials" class="footer-link">客户评价</a>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h4 class="footer-title">帮助中心</h4>
                    <a href="#faq" class="footer-link">常见问题</a>
                    <a href="<?php echo url('/premium'); ?>" class="footer-link">会员服务</a>
                    <a href="<?php echo url('/login'); ?>" class="footer-link">登录</a>
                    <a href="<?php echo url('/register'); ?>" class="footer-link">注册</a>
                </div>
                <div class="col-lg-4 mb-4">
                    <h4 class="footer-title">联系我们</h4>
                    <a href="#" class="footer-link"><i class="bi bi-envelope"></i> contact@example.com</a>
                    <a href="#" class="footer-link"><i class="bi bi-telephone"></i> 400-123-4567</a>
                    <a href="#" class="footer-link"><i class="bi bi-geo-alt"></i> 广州</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?> - 专业视频剪辑服务平台. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php endif; ?>