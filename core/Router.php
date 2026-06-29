<?php
class Router {
    private $routes = [];
    private $uri;
    
    public function __construct() {
        $this->uri = $this->parseUri();
        $this->loadRoutes();
    }
    
    private function parseUri() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $scriptDir = dirname($scriptName);
        
        if ($scriptDir !== '/' && strpos($uri, $scriptDir) === 0) {
            $uri = substr($uri, strlen($scriptDir));
        }
        
        $uri = str_replace('/index.php', '', $uri);
        $uri = rtrim($uri, '/') ?: '/';
        return $uri;
    }
    
    public function getUri() {
        return $this->uri;
    }
    
    private function loadRoutes() {
        $this->get('/', 'HomeController@index');
        
        // 安装路由已移除，使用独立的 setup.php 安装程序
        
        $this->get('/login', 'AuthController@loginForm');
        $this->post('/login', 'AuthController@login');
        $this->get('/register', 'AuthController@registerForm');
        $this->post('/register', 'AuthController@register');
        $this->get('/logout', 'AuthController@logout');
        $this->get('/forgot-password', 'AuthController@forgotPasswordForm');
        $this->post('/forgot-password', 'AuthController@forgotPassword');
        $this->get('/reset-password', 'AuthController@resetPasswordForm');
        $this->post('/reset-password', 'AuthController@resetPassword');
        $this->get('/verify-email', 'AuthController@verifyEmail');
        $this->get('/captcha', 'AuthController@captcha');
        
         $this->get('/dashboard', 'DashboardController@index');
        
        $this->get('/orders', 'OrderController@index');
        $this->get('/orders/create', 'OrderController@create');
        $this->post('/orders/create', 'OrderController@store');
        $this->get('/orders/(\d+)', 'OrderController@show');
        $this->get('/orders/(\d+)/edit', 'OrderController@edit');
        $this->post('/orders/(\d+)/edit', 'OrderController@update');
        $this->post('/orders/(\d+)/accept', 'OrderController@accept');
        $this->post('/orders/(\d+)/quote', 'OrderController@submitQuote');
        $this->post('/orders/(\d+)/confirm-price', 'OrderController@confirmPrice');
        $this->post('/orders/(\d+)/complete', 'OrderController@requestCompletion');
        $this->post('/orders/(\d+)/confirm-completion', 'OrderController@confirmCompletion');
        $this->post('/orders/(\d+)/revision', 'OrderController@requestRevision');
        $this->post('/orders/(\d+)/cancel', 'OrderController@cancel');
        $this->post('/orders/(\d+)/approve-cancel', 'OrderController@approveCancel');
        $this->post('/orders/(\d+)/reject-cancel', 'OrderController@rejectCancel');
        $this->post('/orders/(\d+)/request-change', 'OrderController@requestChange');
        $this->post('/orders/(\d+)/request-abandon', 'OrderController@requestAbandon');
        $this->post('/orders/(\d+)/approve-change', 'OrderController@approveChange');
        $this->post('/orders/(\d+)/reject-change', 'OrderController@rejectChange');
        $this->post('/orders/(\d+)/approve-abandon', 'OrderController@approveAbandon');
        $this->post('/orders/(\d+)/reject-abandon', 'OrderController@rejectAbandon');
        $this->post('/orders/(\d+)/comment', 'OrderController@comment');
        $this->get('/orders/calendar', 'OrderController@calendar');
        $this->get('/orders/api/list', 'OrderController@apiList');
        
        $this->post('/coupon/check', 'CouponController@check');
        
        $this->get('/admin/members', 'MemberController@index');
        $this->get('/admin/members/create', 'MemberController@create');
        $this->post('/admin/members/create', 'MemberController@store');
        $this->get('/admin/members/(\d+)/edit', 'MemberController@edit');
        $this->post('/admin/members/(\d+)/edit', 'MemberController@update');
        $this->post('/admin/members/(\d+)/delete', 'MemberController@delete');
        
        $this->get('/admin/coupons', 'CouponController@index');
        $this->get('/admin/coupons/create', 'CouponController@create');
        $this->post('/admin/coupons/create', 'CouponController@store');
        $this->get('/admin/coupons/(\d+)/edit', 'CouponController@edit');
        $this->post('/admin/coupons/(\d+)/edit', 'CouponController@update');
        $this->post('/admin/coupons/(\d+)/delete', 'CouponController@delete');
        
        $this->get('/admin/video-types', 'VideoTypeController@index');
        $this->get('/admin/video-types/create', 'VideoTypeController@create');
        $this->post('/admin/video-types/create', 'VideoTypeController@store');
        $this->get('/admin/video-types/(\d+)/edit', 'VideoTypeController@edit');
        $this->post('/admin/video-types/(\d+)/edit', 'VideoTypeController@update');
        $this->post('/admin/video-types/(\d+)/delete', 'VideoTypeController@delete');
        
        $this->get('/admin/abilities', 'AbilityController@index');
        $this->get('/admin/abilities/create', 'AbilityController@create');
        $this->post('/admin/abilities/create', 'AbilityController@store');
        $this->get('/admin/abilities/(\d+)/edit', 'AbilityController@edit');
        $this->post('/admin/abilities/(\d+)/edit', 'AbilityController@update');
        $this->post('/admin/abilities/(\d+)/delete', 'AbilityController@delete');
        $this->get('/admin/abilities/get-by-video-type/(\d+)', 'AbilityController@getByVideoType');
        
        $this->get('/admin/finance', 'FinanceController@index');
        $this->get('/admin/finance/transactions', 'FinanceController@transactions');
        $this->get('/admin/finance/withdrawals', 'FinanceController@withdrawals');
        $this->post('/admin/finance/withdrawals/(\d+)/approve', 'FinanceController@approveWithdrawal');
        $this->post('/admin/finance/recharges/(\d+)/approve', 'FinanceController@approveRecharge');
        $this->post('/admin/finance/disputes/(\d+)/resolve', 'FinanceController@resolveDispute');
        $this->post('/admin/finance/update-service-fee', 'FinanceController@updateServiceFee');
        
        $this->post('/admin/users/update-balance', 'UserController@updateBalance');
        
        $this->get('/admin/users', 'UserController@index');
        
        $this->get('/admin/payment-configs', 'PaymentConfigController@index');
        $this->post('/admin/payment-configs/(wechat|alipay)', 'PaymentConfigController@update');
        $this->post('/admin/payment-configs/test/(wechat|alipay)', 'PaymentConfigController@test');
        
        $this->post('/payment/create', 'PaymentController@create');
        $this->post('/payment/notify/wechat', 'PaymentController@notifyWechat');
        $this->post('/payment/notify/alipay', 'PaymentController@notifyAlipay');
        $this->get('/payment/check/([A-Za-z0-9]+)', 'PaymentController@check');
        $this->get('/payment/cancel/([A-Za-z0-9]+)', 'PaymentController@cancel');
        $this->get('/payment/qrcode/([A-Za-z0-9]+)', 'PaymentController@qrcode');
        $this->get('/payment/history', 'PaymentController@history');
        
        $this->get('/profile', 'ProfileController@index');
        $this->post('/profile', 'ProfileController@update');
        $this->post('/profile/editor', 'ProfileController@updateEditor');
        $this->post('/profile/abilities', 'ProfileController@updateAbilities');
        $this->post('/profile/password', 'ProfileController@updatePassword');
        
        $this->get('/wallet', 'WalletController@index');
        $this->post('/wallet/recharge', 'WalletController@recharge');
        $this->post('/wallet/withdraw', 'WalletController@withdraw');
        $this->get('/wallet/transactions', 'WalletController@loadMoreTransactions');
        
        $this->get('/tickets', 'TicketController@index');
        $this->get('/tickets/create', 'TicketController@create');
        $this->post('/tickets/create', 'TicketController@store');
        $this->get('/tickets/(\d+)', 'TicketController@show');
        $this->post('/tickets/(\d+)/reply', 'TicketController@reply');
        $this->post('/tickets/(\d+)/assign', 'TicketController@assign');
        $this->post('/tickets/(\d+)/close', 'TicketController@close');
        $this->post('/tickets/(\d+)/reopen', 'TicketController@reopen');
        $this->post('/tickets/(\d+)/delete', 'TicketController@delete');
        
        $this->get('/premium', 'PremiumController@index');
        $this->post('/premium/purchase', 'PremiumController@purchase');
        $this->post('/premium/check-coupon', 'PremiumController@checkCoupon');
        
        $this->get('/editors', 'EditorListController@index');
        $this->get('/editors/(\d+)', 'EditorListController@show');
        $this->post('/editors/(\d+)/favorite', 'EditorListController@toggleFavorite');
        
        $this->get('/admin/withdrawals', 'WithdrawalController@index');
        $this->post('/admin/withdrawals/(\d+)/approve', 'WithdrawalController@approve');
        $this->post('/admin/withdrawals/(\d+)/reject', 'WithdrawalController@reject');
        
        $this->get('/admin/security', 'SecurityController@index');
        $this->get('/admin/security/logs', 'SecurityController@logs');
        $this->post('/admin/security/settings', 'SecurityController@updateSettings');
        $this->post('/admin/security/test-smtp', 'SecurityController@testSmtp');
        $this->post('/admin/security/send-test-email', 'SecurityController@sendTestEmail');
        
        $this->get('/admin/announcements', 'AnnouncementController@index');
        $this->get('/admin/announcements/create', 'AnnouncementController@create');
        $this->post('/admin/announcements/create', 'AnnouncementController@store');
        $this->get('/admin/announcements/(\d+)/edit', 'AnnouncementController@edit');
        $this->post('/admin/announcements/(\d+)/edit', 'AnnouncementController@update');
        $this->post('/admin/announcements/(\d+)/delete', 'AnnouncementController@delete');
        $this->post('/admin/announcements/(\d+)/toggle-pin', 'AnnouncementController@togglePin');
        $this->post('/admin/announcements/(\d+)/toggle-active', 'AnnouncementController@toggleActive');
        
        $this->get('/admin/settings', 'SettingController@index');
        $this->post('/admin/settings/update', 'SettingController@update');
        $this->post('/admin/settings/reset-home', 'SettingController@resetHome');
        
        $this->post('/editor-application/apply', 'EditorApplicationController@apply');
        $this->get('/admin/editor-applications', 'EditorApplicationController@index');
        $this->get('/admin/editor-applications/(\d+)', 'EditorApplicationController@show');
        $this->post('/admin/editor-applications/(\d+)/approve', 'EditorApplicationController@approve');
        $this->post('/admin/editor-applications/(\d+)/reject', 'EditorApplicationController@reject');
    }
    
    private function get($pattern, $handler) {
        $this->routes['GET'][] = ['pattern' => $pattern, 'handler' => $handler];
    }
    
    private function post($pattern, $handler) {
        $this->routes['POST'][] = ['pattern' => $pattern, 'handler' => $handler];
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $routes = $this->routes[$method] ?? [];
        
        foreach ($routes as $route) {
            $pattern = '#^' . $route['pattern'] . '$#';
            if (preg_match($pattern, $this->uri, $matches)) {
                array_shift($matches);
                return $this->callHandler($route['handler'], $matches);
            }
        }
        
        http_response_code(404);
        View::render('errors/404');
    }
    
    private function callHandler($handler, $params) {
        list($controller, $method) = explode('@', $handler);
        
        if (!class_exists($controller)) {
            throw new Exception("控制器 {$controller} 不存在");
        }
        
        $controllerInstance = new $controller();
        
        if (!method_exists($controllerInstance, $method)) {
            throw new Exception("方法 {$method} 在控制器 {$controller} 中不存在");
        }
        
        return call_user_func_array([$controllerInstance, $method], $params);
    }
}
