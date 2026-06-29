<?php
class SecurityController extends Controller {
    private $logModel;
    private $settingModel;
    
    public function __construct() {
        $this->logModel = new LogModel();
        $this->settingModel = new SettingModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $settings = $this->settingModel->getAll();
        
        $this->view('admin/security/index', [
            'settings' => $settings
        ]);
    }
    
    public function logs() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $action = $_GET['action'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 50;
        
        $logs = $this->logModel->getRecentLogs($perPage);
        
        $this->view('admin/security/logs', [
            'logs' => $logs,
            'action' => $action
        ]);
    }
    
    public function updateSettings() {
        $this->requireAuth();
        $this->requireLevel(5);
        $this->validateCsrf();
        
        $settings = [
            'max_login_attempts' => intval($_POST['max_login_attempts'] ?? 5),
            'login_lockout_minutes' => intval($_POST['login_lockout_minutes'] ?? 30),
            'enable_email_verify' => isset($_POST['enable_email_verify']),
            'enable_captcha' => isset($_POST['enable_captcha']),
            'smtp_host' => $_POST['smtp_host'] ?? '',
            'smtp_port' => intval($_POST['smtp_port'] ?? 587),
            'smtp_user' => $_POST['smtp_user'] ?? '',
            'smtp_pass' => $_POST['smtp_pass'] ?? '',
            'smtp_from' => $_POST['smtp_from'] ?? '',
            'smtp_from_name' => $_POST['smtp_from_name'] ?? ''
        ];
        
        foreach ($settings as $key => $value) {
            $this->settingModel->set($key, $value);
        }
        
        $this->logModel->log(Auth::id(), 'security_settings_update', '更新安全设置');
        
        Session::flash('success', '设置更新成功');
        redirect('/admin/security');
    }
    
    public function testSmtp() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $mailer = new Mailer();
        $result = $mailer->testConnection();
        
        json_response($result);
    }
    
    public function sendTestEmail() {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $testEmail = $_POST['email'] ?? '';
        
        if (empty($testEmail) || !filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
            json_response(['success' => false, 'message' => '请输入有效的邮箱地址']);
            return;
        }
        
        $mailer = new Mailer();
        
        if (!$mailer->isConfigured()) {
            json_response(['success' => false, 'message' => 'SMTP未配置，请先保存SMTP设置']);
            return;
        }
        
        $subject = '测试邮件 - ' . SITE_NAME;
        $body = "这是一封测试邮件，发送时间: " . date('Y-m-d H:i:s') . "<br><br>如果您收到这封邮件，说明SMTP配置正确。";
        
        $result = $mailer->send($testEmail, $subject, $body, true);
        
        if ($result) {
            json_response(['success' => true, 'message' => '测试邮件已发送，请检查收件箱（可能在垃圾邮件中）']);
        } else {
            json_response(['success' => false, 'message' => '邮件发送失败，请检查SMTP配置']);
        }
    }
}
