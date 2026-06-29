<?php
class UserModel extends Model {
    protected $table = 'users';
    
    public function findByUsername($username) {
        return $this->whereFirst('username = ?', [$username]);
    }
    
    public function findByEmail($email) {
        return $this->whereFirst('email = ?', [$email]);
    }
    
    public function findByEmailToken($token) {
        return $this->whereFirst('email_verify_token = ?', [$token]);
    }
    
    public function findByLevel($level) {
        return $this->where('level = ?', [$level], 'created_at DESC');
    }
    
    public function getEditors() {
        return $this->where('level >= ?', [3], 'username ASC');
    }
    
    public function getActiveEditors() {
        return $this->where('level >= ? AND status = ?', [3, 'active'], 'username ASC');
    }
    
    public function updateLastLogin($userId) {
        return $this->update($userId, [
            'last_login' => date('Y-m-d H:i:s'),
            'login_ip' => get_client_ip()
        ]);
    }
    
    public function updatePassword($userId, $password) {
        return $this->update($userId, [
            'password' => Auth::hashPassword($password)
        ]);
    }
    
    public function getStatistics() {
        return [
            'total' => $this->count(),
            'members' => $this->count('level = ?', [1]),
            'premium' => $this->count('level = ?', [2]),
            'editors' => $this->count('level = ?', [3]),
            'managers' => $this->count('level >= ?', [4])
        ];
    }
    
    public function addBalance($userId, $amount) {
        $user = $this->find($userId);
        if (!$user) return false;
        
        return $this->update($userId, [
            'balance' => $user['balance'] + $amount
        ]);
    }
    
    public function deductBalance($userId, $amount) {
        $user = $this->find($userId);
        if (!$user) return false;
        
        if ($user['balance'] < $amount) return false;
        
        return $this->update($userId, [
            'balance' => $user['balance'] - $amount
        ]);
    }
    
    public function addInProgressBalance($userId, $amount) {
        $user = $this->find($userId);
        if (!$user) return false;
        
        return $this->update($userId, [
            'balance' => $user['balance'] - $amount,
            'in_progress_balance' => $user['in_progress_balance'] + $amount
        ]);
    }
    
    public function releaseInProgressBalance($userId, $amount) {
        $user = $this->find($userId);
        if (!$user) return false;
        
        return $this->update($userId, [
            'in_progress_balance' => $user['in_progress_balance'] - $amount
        ]);
    }
    
    public function transferInProgressToEditor($clientId, $editorId, $amount, $orderId = null) {
        $client = $this->find($clientId);
        $editor = $this->find($editorId);
        
        if (!$client || !$editor) return false;
        
        $this->db->beginTransaction();
        
        try {
            $this->update($clientId, [
                'in_progress_balance' => $client['in_progress_balance'] - $amount
            ]);
            
            $serviceFeeRate = $this->getServiceFeeRate();
            $serviceFee = round($amount * $serviceFeeRate / 100, 2);
            $editorNetIncome = $amount - $serviceFee;
            
            $this->update($editorId, [
                'balance' => $editor['balance'] + $editorNetIncome
            ]);
            
            if ($orderId) {
                $orderModel = new OrderModel();
                $orderModel->update($orderId, [
                    'service_fee' => $serviceFee,
                    'editor_net_income' => $editorNetIncome
                ]);
            }
            
            if ($serviceFee > 0) {
                $transactionModel = new TransactionModel();
                $transactionModel->create([
                    'user_id' => $editorId,
                    'order_id' => $orderId,
                    'type' => 'service_fee',
                    'amount' => $serviceFee,
                    'balance_before' => $editor['balance'],
                    'balance_after' => $editor['balance'] + $editorNetIncome,
                    'description' => "订单服务费扣除 ({$serviceFeeRate}%)",
                    'status' => 'completed',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }
    
    private function getServiceFeeRate() {
        $prefix = DB_PREFIX;
        $config = $this->db->fetch("SELECT config_value FROM {$prefix}system_configs WHERE config_key = 'service_fee_rate'");
        return $config ? floatval($config['config_value']) : 0;
    }
    
    public function refundInProgressBalance($userId, $amount) {
        $user = $this->find($userId);
        if (!$user) return false;
        
        return $this->update($userId, [
            'balance' => $user['balance'] + $amount,
            'in_progress_balance' => $user['in_progress_balance'] - $amount
        ]);
    }
    
    public function hasEnoughBalance($userId, $amount) {
        $user = $this->find($userId);
        if (!$user) return false;
        
        return $user['balance'] >= $amount;
    }
    
    public function getUserWithStats($userId) {
        $user = $this->find($userId);
        if (!$user) return null;
        
        $orderModel = new OrderModel();
        
        if ($user['level'] == 3) {
            $user['active_orders'] = $orderModel->count("editor_id = ? AND status IN ('accepted', 'in_progress', 'revision')", [$userId]);
            $user['completed_orders'] = $orderModel->count("editor_id = ? AND status = 'completed'", [$userId]);
        } else {
            $user['active_orders'] = $orderModel->count("user_id = ? AND status NOT IN ('completed', 'cancelled')", [$userId]);
            $user['completed_orders'] = $orderModel->count("user_id = ? AND status = 'completed'", [$userId]);
        }
        
        return $user;
    }
    
    public function getEditorsWithStats($limit, $offset) {
        $sql = "SELECT u.id, u.username, u.avatar, u.editor_nickname, u.editor_age, 
                       u.editor_introduction, u.editor_portfolio, u.created_at,
                       COUNT(DISTINCT o.id) as order_count
                FROM {prefix}{$this->table} u
                LEFT JOIN {prefix}orders o ON u.id = o.editor_id AND o.status = 'completed'
                WHERE u.level = 3
                GROUP BY u.id
                ORDER BY order_count DESC
                LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    public function getUserFavorites($userId) {
        $sql = "SELECT editor_id FROM {prefix}editor_favorites WHERE user_id = ?";
        $results = $this->db->fetchAll($sql, [$userId]);
        return array_column($results, 'editor_id');
    }
    
    public function toggleFavorite($userId, $editorId) {
        $existing = $this->db->fetch(
            "SELECT id FROM {prefix}editor_favorites WHERE user_id = ? AND editor_id = ?",
            [$userId, $editorId]
        );
        
        if ($existing) {
            $this->db->query(
                "DELETE FROM {prefix}editor_favorites WHERE user_id = ? AND editor_id = ?",
                [$userId, $editorId]
            );
            return false;
        } else {
            $this->db->query(
                "INSERT INTO {prefix}editor_favorites (user_id, editor_id, created_at) VALUES (?, ?, ?)",
                [$userId, $editorId, date('Y-m-d H:i:s')]
            );
            return true;
        }
    }
    
    public function getEditorDetail($id) {
        $sql = "SELECT u.*, 
                       COUNT(DISTINCT o.id) as order_count
                FROM {prefix}{$this->table} u
                LEFT JOIN {prefix}orders o ON u.id = o.editor_id AND o.status = 'completed'
                WHERE u.id = ?
                GROUP BY u.id";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function isFavorited($userId, $editorId) {
        $existing = $this->db->fetch(
            "SELECT id FROM {prefix}editor_favorites WHERE user_id = ? AND editor_id = ?",
            [$userId, $editorId]
        );
        return !empty($existing);
    }
}
