<?php
class WithdrawalModel extends Model {
    protected $table = 'withdrawals';
    
    public function getUserPendingWithdrawals($userId) {
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE user_id = ? AND status = 'pending' ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$userId]);
    }
    
    public function getPendingWithdrawals($limit = 20) {
        $sql = "SELECT w.*, u.username, u.email 
                FROM {prefix}{$this->table} w 
                LEFT JOIN {prefix}users u ON w.user_id = u.id 
                WHERE w.status = 'pending' 
                ORDER BY w.created_at DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    public function getAllWithdrawals($status = '', $page = 1, $perPage = 20) {
        $offset = ($page - 1) * $perPage;
        $where = $status ? "WHERE w.status = ?" : "WHERE 1=1";
        
        $sql = "SELECT w.*, u.username, u.email 
                FROM {prefix}{$this->table} w 
                LEFT JOIN {prefix}users u ON w.user_id = u.id 
                {$where}
                ORDER BY w.created_at DESC 
                LIMIT {$perPage} OFFSET {$offset}";
        
        $params = $status ? [$status] : [];
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as pending_amount,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count,
                    SUM(CASE WHEN status = 'approved' THEN amount ELSE 0 END) as approved_amount,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_count,
                    SUM(CASE WHEN status = 'rejected' THEN amount ELSE 0 END) as rejected_amount
                FROM {prefix}{$this->table}";
        
        $result = $this->db->fetch($sql);
        
        return [
            'total' => (int)($result['total'] ?? 0),
            'pending_count' => (int)($result['pending_count'] ?? 0),
            'pending_amount' => (float)($result['pending_amount'] ?? 0),
            'approved_count' => (int)($result['approved_count'] ?? 0),
            'approved_amount' => (float)($result['approved_amount'] ?? 0),
            'rejected_count' => (int)($result['rejected_count'] ?? 0),
            'rejected_amount' => (float)($result['rejected_amount'] ?? 0)
        ];
    }
    
    public function approve($id, $approvedBy) {
        $withdrawal = $this->find($id);
        
        if (!$withdrawal || $withdrawal['status'] !== 'pending') {
            return false;
        }
        
        $userModel = new UserModel();
        $user = $userModel->find($withdrawal['user_id']);
        
        $newPendingBalance = ($user['pending_balance'] ?? 0) - $withdrawal['amount'];
        
        $userModel->update($withdrawal['user_id'], ['pending_balance' => $newPendingBalance]);
        
        return $this->update($id, [
            'status' => 'approved',
            'approved_at' => date('Y-m-d H:i:s'),
            'approved_by' => $approvedBy
        ]);
    }
    
    public function reject($id, $rejectedBy, $reason = '') {
        $withdrawal = $this->find($id);
        
        if (!$withdrawal || $withdrawal['status'] !== 'pending') {
            return false;
        }
        
        $userModel = new UserModel();
        $user = $userModel->find($withdrawal['user_id']);
        
        $newBalance = $user['balance'] + $withdrawal['amount'];
        $newPendingBalance = ($user['pending_balance'] ?? 0) - $withdrawal['amount'];
        
        $userModel->update($withdrawal['user_id'], [
            'balance' => $newBalance,
            'pending_balance' => $newPendingBalance
        ]);
        
        $transactionModel = new TransactionModel();
        $transactionModel->create([
            'user_id' => $withdrawal['user_id'],
            'type' => 'refund',
            'amount' => $withdrawal['amount'],
            'balance_before' => $user['balance'],
            'balance_after' => $newBalance,
            'description' => '提现被拒绝退回 #' . $id . ($reason ? '：' . $reason : ''),
            'status' => 'completed',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return $this->update($id, [
            'status' => 'rejected',
            'rejected_at' => date('Y-m-d H:i:s'),
            'rejected_by' => $rejectedBy,
            'reject_reason' => $reason
        ]);
    }
    
    public function getPaginated($page, $perPage, $status = '') {
        $sql = "SELECT w.*, u.username, u.email 
                FROM {prefix}{$this->table} w 
                LEFT JOIN {prefix}users u ON w.user_id = u.id";
        
        $conditions = [];
        $params = [];
        
        if ($status) {
            $conditions[] = 'w.status = ?';
            $params[] = $status;
        }
        
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        
        $sql .= ' ORDER BY w.created_at DESC';
        $sql .= ' LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage);
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function countFiltered($status = '') {
        $conditions = [];
        $params = [];
        
        if ($status) {
            $conditions[] = 'status = ?';
            $params[] = $status;
        }
        
        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return $this->count($where, $params);
    }
}
