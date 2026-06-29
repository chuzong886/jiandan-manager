<?php
class Auth {
    private static $user = null;
    
    public static function login($user) {
        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('user_level', $user['level']);
        self::$user = $user;
        
        self::logLogin($user['id']);
    }
    
    public static function logout() {
        self::$user = null;
        Session::destroy();
    }
    
    public static function user() {
        if (self::$user === null) {
            $userId = Session::get('user_id');
            if ($userId) {
                $model = new UserModel();
                self::$user = $model->find($userId);
            }
        }
        return self::$user;
    }
    
    public static function id() {
        return Session::get('user_id');
    }
    
    public static function check() {
        return Session::has('user_id');
    }
    
    public static function level() {
        return Session::get('user_level', 0);
    }
    
    public static function isLevel($level) {
        return self::level() >= $level;
    }
    
    public static function isAdmin() {
        return self::level() >= 4;
    }
    
    public static function isSuperAdmin() {
        return self::level() >= 5;
    }
    
    public static function can($permission) {
        $permissions = self::getPermissions();
        return in_array($permission, $permissions);
    }
    
    public static function getPermissions() {
        $level = self::level();
        
        $permissionMap = [
            1 => ['order_view', 'order_create', 'profile'],
            2 => ['order_view', 'order_create', 'order_edit', 'profile'],
            3 => ['order_view', 'order_create', 'order_edit', 'order_accept', 'order_complete', 'video_type', 'ability', 'profile'],
            4 => ['order_all', 'member_manage', 'coupon', 'video_type', 'ability', 'finance', 'profile', 'security'],
            5 => ['all']
        ];
        
        return $permissionMap[$level] ?? [];
    }
    
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
    }
    
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    private static function logLogin($userId) {
        $logModel = new LogModel();
        $logModel->create([
            'user_id' => $userId,
            'action' => 'login',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
