<?php
class ProfileController extends Controller {
    public function index() {
        $this->requireAuth();
        
        $user = Auth::user();
        
        $data = ['user' => $user];
        
        if ($user['level'] == 3) {
            $abilityModel = new AbilityModel();
            $data['abilities'] = $abilityModel->getAllAbilities();
            $data['editorAbilities'] = $abilityModel->getEditorAbilities($user['id']);
        }
        
        $this->view('profile/index', $data);
    }
    
    public function update() {
        $this->requireAuth();
        $this->validateCsrf();
        
        $user = Auth::user();
        
        $errors = [];
        
        $phone = trim($_POST['phone'] ?? '');
        if ($phone && !preg_match('/^1[3-9]\d{9}$/', $phone)) {
            $errors['phone'] = '请输入有效的手机号码';
        }
        
        if (!empty($errors)) {
            $this->view('profile/index', [
                'errors' => $errors,
                'user' => $user
            ]);
            return;
        }
        
        $userModel = new UserModel();
        $userModel->update($user['id'], [
            'phone' => $phone
        ]);
        
        $logModel = new LogModel();
        $logModel->log($user['id'], 'profile_update', '更新个人资料');
        
        Session::flash('success', '资料更新成功');
        redirect('/profile');
    }
    
    public function updateEditor() {
        $this->requireAuth();
        $this->validateCsrf();
        
        $user = Auth::user();
        
        if ($user['level'] != 3) {
            http_response_code(403);
            return;
        }
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $nickname = trim($_POST['editor_nickname'] ?? '');
        $age = intval($_POST['editor_age'] ?? 0);
        $introduction = trim($_POST['editor_introduction'] ?? '');
        $portfolio = trim($_POST['editor_portfolio'] ?? '');
        
        $errors = [];
        
        if ($nickname && mb_strlen($nickname) > 100) {
            $errors['editor_nickname'] = '昵称不能超过100个字符';
        }
        
        if ($age && ($age < 1 || $age > 150)) {
            $errors['editor_age'] = '请输入有效的年龄';
        }
        
        if ($introduction && mb_strlen($introduction) > 1000) {
            $errors['editor_introduction'] = '自我介绍不能超过1000个字符';
        }
        
        if ($portfolio && mb_strlen($portfolio) > 500) {
            $errors['editor_portfolio'] = '样片链接不能超过500个字符';
        }
        
        if (!empty($errors)) {
            json_response(['success' => false, 'errors' => $errors]);
            return;
        }
        
        $userModel = new UserModel();
        $userModel->update($user['id'], [
            'editor_nickname' => $nickname ?: null,
            'editor_age' => $age ?: null,
            'editor_introduction' => $introduction ?: null,
            'editor_portfolio' => $portfolio ?: null
        ]);
        
        $logModel = new LogModel();
        $logModel->log($user['id'], 'editor_profile_update', '更新剪辑师资料');
        
        json_response(['success' => true, 'message' => '剪辑师资料更新成功']);
    }
    
    public function updateAbilities() {
        $this->requireAuth();
        $this->validateCsrf();
        
        $user = Auth::user();
        
        if ($user['level'] != 3) {
            http_response_code(403);
            return;
        }
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $abilities = $_POST['abilities'] ?? [];
        
        if (!is_array($abilities)) {
            $abilities = [];
        }
        
        $abilities = array_map('intval', $abilities);
        
        $abilityModel = new AbilityModel();
        $abilityModel->updateEditorAbilities($user['id'], $abilities);
        
        $logModel = new LogModel();
        $logModel->log($user['id'], 'editor_abilities_update', '更新能力标签');
        
        json_response(['success' => true, 'message' => '能力标签更新成功']);
    }
    
    public function updatePassword() {
        $this->requireAuth();
        $this->validateCsrf();
        
        $user = Auth::user();
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        if (empty($currentPassword)) {
            $errors['current_password'] = '请输入当前密码';
        } elseif (!Auth::verifyPassword($currentPassword, $user['password'])) {
            $errors['current_password'] = '当前密码错误';
        }
        
        if (empty($newPassword)) {
            $errors['new_password'] = '请输入新密码';
        } elseif (strlen($newPassword) < 6) {
            $errors['new_password'] = '密码长度至少6个字符';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = '两次输入的密码不一致';
        }
        
        if (!empty($errors)) {
            $this->view('profile/index', [
                'errors' => $errors,
                'user' => $user,
                'activeTab' => 'password'
            ]);
            return;
        }
        
        $userModel = new UserModel();
        $userModel->updatePassword($user['id'], $newPassword);
        
        $logModel = new LogModel();
        $logModel->log($user['id'], 'password_change', '修改密码');
        
        Session::flash('success', '密码修改成功');
        redirect('/profile');
    }
}
