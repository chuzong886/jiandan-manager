<?php
class AuthController extends Controller {
    public function loginForm() {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        
        View::setLayout('layouts/auth');
        $this->view('auth/login');
    }
    
    public function login() {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'username' => 'required',
            'password' => 'required'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/login');
        }
        
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        if ($this->isLockedOut($username)) {
            Session::flash('error', '登录尝试次数过多，请稍后再试');
            redirect('/login');
        }
        
        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);
        
        if (!$user) {
            $user = $userModel->findByEmail($username);
        }
        
        if (!$user || !Auth::verifyPassword($password, $user['password'])) {
            $this->recordLoginAttempt($username, false);
            Session::flash('error', '用户名或密码错误');
            redirect('/login');
        }
        
        if ($user['status'] !== 'active') {
            Session::flash('error', '账户已被禁用，请联系管理员');
            redirect('/login');
        }
        
        $this->recordLoginAttempt($username, true);
        $userModel->updateLastLogin($user['id']);
        
        Auth::login($user);
        
        redirect('/dashboard');
    }
    
    public function registerForm() {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        
        View::setLayout('layouts/auth');
        $this->view('auth/register');
    }
    
    public function register() {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'password_confirm' => 'required'
        ]);
        
        if ($_POST['password'] !== $_POST['password_confirm']) {
            $errors['password_confirm'] = '两次输入的密码不一致';
        }
        
        if (!$this->verifyCaptcha($_POST['captcha'] ?? '')) {
            $errors['captcha'] = '验证码错误';
        }
        
        $userModel = new UserModel();
        
        if ($userModel->findByUsername($_POST['username'])) {
            $errors['username'] = '用户名已存在';
        }
        
        if ($userModel->findByEmail($_POST['email'])) {
            $errors['email'] = '邮箱已被注册';
        }
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/register');
        }
        
        $settingModel = new SettingModel();
        $needEmailVerify = $settingModel->get('enable_email_verify');
        
        $status = $needEmailVerify ? 'inactive' : 'active';
        $emailToken = $needEmailVerify ? bin2hex(random_bytes(32)) : null;
        
        $userId = $userModel->create([
            'username' => $_POST['username'],
            'password' => Auth::hashPassword($_POST['password']),
            'email' => $_POST['email'],
            'level' => 1,
            'status' => $status,
            'email_verify_token' => $emailToken,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        if ($needEmailVerify) {
            $verifyLink = url('/verify-email?token=' . $emailToken, true);
            $this->sendVerificationEmail($_POST['email'], $verifyLink);
            Session::flash('success', '注册成功！请查收邮件验证邮箱后登录');
        } else {
            $logModel = new LogModel();
            $logModel->log($userId, 'register', '新用户注册');
            Session::flash('success', '注册成功！请登录');
        }
        
        redirect('/login');
    }
    
    public function logout() {
        Auth::logout();
        redirect('/login');
    }
    
    public function captcha() {
        $num1 = rand(1, 50);
        $num2 = rand(1, 50);
        $operator = rand(0, 1) ? '+' : '-';
        
        if ($operator === '-' && $num1 < $num2) {
            $temp = $num1;
            $num1 = $num2;
            $num2 = $temp;
        }
        
        $answer = $operator === '+' ? $num1 + $num2 : $num1 - $num2;
        
        Session::set('captcha_answer', $answer);
        Session::set('captcha_time', time());
        
        json_response([
            'num1' => $num1,
            'num2' => $num2,
            'operator' => $operator
        ]);
    }
    
    public function forgotPasswordForm() {
        View::setLayout('layouts/auth');
        $this->view('auth/forgot-password');
    }
    
    public function forgotPassword() {
        $errors = $this->validate($_POST, [
            'email' => 'required|email'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/forgot-password');
        }
        
        $userModel = new UserModel();
        $user = $userModel->findByEmail($_POST['email']);
        
        if ($user) {
            $resetModel = new PasswordResetModel();
            $token = $resetModel->createToken($_POST['email']);
            
            $resetLink = url('/reset-password?token=' . $token, true);
            
            $this->sendPasswordResetEmail($_POST['email'], $resetLink);
        }
        
        Session::flash('success', '如果该邮箱已注册，您将收到密码重置邮件');
        redirect('/login');
    }
    
    public function resetPasswordForm() {
        $token = $_GET['token'] ?? '';
        
        $resetModel = new PasswordResetModel();
        $reset = $resetModel->findByToken($token);
        
        if (!$reset) {
            Session::flash('error', '重置链接无效或已过期');
            redirect('/login');
        }
        
        View::setLayout('layouts/auth');
        $this->view('auth/reset-password', ['token' => $token, 'email' => $reset['email']]);
    }
    
    public function resetPassword() {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        
        $resetModel = new PasswordResetModel();
        $reset = $resetModel->findByToken($token);
        
        if (!$reset) {
            Session::flash('error', '重置链接无效或已过期');
            redirect('/login');
        }
        
        if (strlen($password) < 6) {
            Session::flash('error', '密码长度至少6位');
            redirect('/reset-password?token=' . $token);
        }
        
        if ($password !== $passwordConfirm) {
            Session::flash('error', '两次输入的密码不一致');
            redirect('/reset-password?token=' . $token);
        }
        
        $userModel = new UserModel();
        $user = $userModel->findByEmail($reset['email']);
        
        if ($user) {
            $userModel->updatePassword($user['id'], $password);
            $resetModel->deleteToken($token);
            
            Session::flash('success', '密码重置成功，请登录');
        }
        
        redirect('/login');
    }
    
    private function verifyCaptcha($answer) {
        $storedAnswer = Session::get('captcha_answer');
        $captchaTime = Session::get('captcha_time');
        
        if (!$storedAnswer || !$captchaTime) {
            return false;
        }
        
        if (time() - $captchaTime > 300) {
            return false;
        }
        
        Session::delete('captcha_answer');
        Session::delete('captcha_time');
        
        return (int)$answer === (int)$storedAnswer;
    }
    
    private function isLockedOut($username) {
        $ip = get_client_ip();
        $lockoutTime = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        
        $sql = "SELECT COUNT(*) as count FROM {prefix}login_attempts 
                WHERE (ip = ? OR username = ?) AND success = 0 AND created_at > ?";
        
        $db = Database::getInstance();
        $result = $db->fetch($sql, [$ip, $username, $lockoutTime]);
        
        return $result['count'] >= 5;
    }
    
    private function recordLoginAttempt($username, $success) {
        $db = Database::getInstance();
        $db->insert('login_attempts', [
            'ip' => get_client_ip(),
            'username' => $username,
            'success' => $success ? 1 : 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    private function sendVerificationEmail($email, $verifyLink) {
        $mailer = new Mailer();
        
        if (!$mailer->isConfigured()) {
            return false;
        }
        
        $subject = '邮箱验证 - ' . SITE_NAME;
        
        $template = '
            <h2 style="margin: 0 0 20px 0; color: #333; font-size: 20px;">欢迎注册！</h2>
            <p style="margin: 0 0 20px 0; color: #666; font-size: 16px; line-height: 1.6;">
                感谢您注册账户，请点击下方按钮验证您的邮箱地址：
            </p>
            <table role="presentation" cellspacing="0" cellpadding="0" style="margin: 30px 0;">
                <tr>
                    <td style="border-radius: 5px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <a href="' . $verifyLink . '" style="display: inline-block; padding: 12px 30px; color: #ffffff; text-decoration: none; font-size: 16px; font-weight: bold;">验证邮箱</a>
                    </td>
                </tr>
            </table>
            <p style="margin: 20px 0 0 0; color: #999; font-size: 14px;">
                如果按钮无法点击，请复制以下链接到浏览器：<br>
                <a href="' . $verifyLink . '" style="color: #667eea; word-break: break-all;">' . $verifyLink . '</a>
            </p>
            <p style="margin: 20px 0 0 0; color: #999; font-size: 14px;">
                此链接24小时内有效。如果您没有注册账户，请忽略此邮件。
            </p>';
        
        $body = Mailer::renderTemplate($template);
        
        return $mailer->send($email, $subject, $body, true);
    }
    
    private function sendPasswordResetEmail($email, $resetLink) {
        $mailer = new Mailer();
        
        if (!$mailer->isConfigured()) {
            return false;
        }
        
        $subject = '密码重置 - ' . SITE_NAME;
        
        $template = '
            <h2 style="margin: 0 0 20px 0; color: #333; font-size: 20px;">重置密码</h2>
            <p style="margin: 0 0 20px 0; color: #666; font-size: 16px; line-height: 1.6;">
                您收到这封邮件是因为您请求重置密码。请点击下方按钮设置新密码：
            </p>
            <table role="presentation" cellspacing="0" cellpadding="0" style="margin: 30px 0;">
                <tr>
                    <td style="border-radius: 5px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <a href="' . $resetLink . '" style="display: inline-block; padding: 12px 30px; color: #ffffff; text-decoration: none; font-size: 16px; font-weight: bold;">重置密码</a>
                    </td>
                </tr>
            </table>
            <p style="margin: 20px 0 0 0; color: #999; font-size: 14px;">
                如果按钮无法点击，请复制以下链接到浏览器：<br>
                <a href="' . $resetLink . '" style="color: #667eea; word-break: break-all;">' . $resetLink . '</a>
            </p>
            <p style="margin: 20px 0 0 0; color: #999; font-size: 14px;">
                此链接1小时内有效。如果您没有请求重置密码，请忽略此邮件。
            </p>';
        
        $body = Mailer::renderTemplate($template);
        
        return $mailer->send($email, $subject, $body, true);
    }
    
    public function verifyEmail() {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            Session::flash('error', '验证链接无效');
            redirect('/login');
        }
        
        $userModel = new UserModel();
        $user = $userModel->findByEmailToken($token);
        
        if (!$user) {
            Session::flash('error', '验证链接无效或已过期');
            redirect('/login');
        }
        
        $userModel->update($user['id'], [
            'status' => 'active',
            'email_verified' => 1,
            'email_verify_token' => null
        ]);
        
        $logModel = new LogModel();
        $logModel->log($user['id'], 'email_verify', '邮箱验证成功');
        
        Session::flash('success', '邮箱验证成功！请登录');
        redirect('/login');
    }
}
