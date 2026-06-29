<?php
class Controller {
    protected function view($view, $data = []) {
        View::render($view, $data);
    }
    
    protected function json($data, $code = 200) {
        json_response($data, $code);
    }
    
    protected function redirect($url) {
        redirect($url);
    }
    
    protected function back() {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        redirect($referer);
    }
    
    protected function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $ruleSet) {
            $rulesArray = explode('|', $ruleSet);
            $value = $data[$field] ?? null;
            
            foreach ($rulesArray as $rule) {
                if ($rule === 'required' && empty($value)) {
                    $errors[$field] = "字段 {$field} 是必填的";
                    break;
                }
                
                if (strpos($rule, 'min:') === 0) {
                    $min = (int)substr($rule, 4);
                    if (strlen($value) < $min) {
                        $errors[$field] = "字段 {$field} 最少需要 {$min} 个字符";
                        break;
                    }
                }
                
                if (strpos($rule, 'max:') === 0) {
                    $max = (int)substr($rule, 4);
                    if (strlen($value) > $max) {
                        $errors[$field] = "字段 {$field} 最多允许 {$max} 个字符";
                        break;
                    }
                }
                
                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "字段 {$field} 必须是有效的邮箱地址";
                    break;
                }
                
                if ($rule === 'numeric' && !is_numeric($value)) {
                    $errors[$field] = "字段 {$field} 必须是数字";
                    break;
                }
                
                if (strpos($rule, 'in:') === 0) {
                    $allowed = explode(',', substr($rule, 3));
                    if (!in_array($value, $allowed)) {
                        $errors[$field] = "字段 {$field} 的值无效";
                        break;
                    }
                }
            }
        }
        
        return $errors;
    }
    
    protected function old($field) {
        return Session::getFlash('old')[$field] ?? '';
    }
    
    protected function withErrors($errors) {
        Session::flash('errors', $errors);
        return $this;
    }
    
    protected function withInput() {
        Session::flash('old', $_POST);
        return $this;
    }
    
    protected function requireAuth() {
        if (!Auth::check()) {
            redirect('/login');
        }
    }
    
    protected function requireLevel($level) {
        if (!Auth::isLevel($level)) {
            http_response_code(403);
            View::render('errors/403');
            exit;
        }
    }
    
    protected function requireMinLevel($level) {
        if (Auth::level() < $level) {
            http_response_code(403);
            View::render('errors/403');
            exit;
        }
    }
    
    protected function requireAdmin() {
        if (Auth::level() < 4) {
            http_response_code(403);
            View::render('errors/403');
            exit;
        }
    }
    
    protected function requireFinanceOrAdmin() {
        if (!in_array(Auth::level(), [4, 5])) {
            http_response_code(403);
            View::render('errors/403');
            exit;
        }
    }
    
    protected function requirePermission($permission) {
        if (!Auth::can($permission) && !Auth::isSuperAdmin()) {
            http_response_code(403);
            View::render('errors/403');
            exit;
        }
    }
    
    protected function validateCsrf() {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        
        if (!verify_csrf_token($token)) {
            if (is_ajax()) {
                json_response(['success' => false, 'message' => 'CSRF token 验证失败，请刷新页面重试'], 403);
            } else {
                http_response_code(403);
                die('CSRF token 验证失败，请刷新页面重试');
            }
            exit;
        }
    }
}
