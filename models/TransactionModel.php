<?php
class TransactionModel extends Model {
    protected $table = 'transactions';
    
    public function getUserTransactions($userId, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE user_id = ? ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT {$limit}";
            if ($offset > 0) {
                $sql .= " OFFSET {$offset}";
            }
        }
        return $this->db->fetchAll($sql, [$userId]);
    }
    
    public function getOrderTransactions($orderId) {
        return $this->where('order_id = ?', [$orderId], 'created_at DESC');
    }
    
    public function getRecentTransactions($limit = 10) {
        $sql = "SELECT t.*, u.username 
                FROM {prefix}{$this->table} t
                LEFT JOIN {prefix}users u ON t.user_id = u.id
                ORDER BY t.created_at DESC
                LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                    SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as total_income,
                    SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as total_expense,
                    COUNT(*) as total_count
                FROM {prefix}{$this->table}";
        $stats = $this->db->fetch($sql);
        
        $balanceSql = "SELECT COALESCE(SUM(balance), 0) as total_balance FROM {prefix}users";
        $balanceResult = $this->db->fetch($balanceSql);
        $stats['total_balance'] = $balanceResult['total_balance'] ?? 0;
        
        return $stats;
    }
    
    public function getMonthlyStatistics($year, $month) {
        $startDate = "{$year}-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
        $endDate = date('Y-m-t', strtotime($startDate));
        
        $sql = "SELECT 
                    SUM(CASE WHEN type IN ('income', 'recharge', 'refund') THEN amount ELSE 0 END) as income,
                    SUM(CASE WHEN type IN ('expense', 'withdraw') THEN amount ELSE 0 END) as expense,
                    DATE(created_at) as date
                FROM {prefix}{$this->table}
                WHERE created_at BETWEEN ? AND ?
                GROUP BY DATE(created_at)
                ORDER BY date ASC";
        
        return $this->db->fetchAll($sql, [$startDate, $endDate . ' 23:59:59']);
    }
    
    public function createIncome($data) {
        $data['type'] = 'income';
        return $this->create($data);
    }
    
    public function createExpense($data) {
        $data['type'] = 'expense';
        return $this->create($data);
    }
    
    public function getPaginated($page, $perPage, $type = '', $userId = 0) {
        $sql = "SELECT t.*, u.username 
                FROM {prefix}{$this->table} t
                LEFT JOIN {prefix}users u ON t.user_id = u.id";
        
        $conditions = [];
        $params = [];
        
        if ($type) {
            $conditions[] = 't.type = ?';
            $params[] = $type;
        }
        
        if ($userId > 0) {
            $conditions[] = 't.user_id = ?';
            $params[] = $userId;
        }
        
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        
        $sql .= ' ORDER BY t.created_at DESC';
        $sql .= ' LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage);
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function countFiltered($type = '', $userId = 0) {
        $conditions = [];
        $params = [];
        
        if ($type) {
            $conditions[] = 'type = ?';
            $params[] = $type;
        }
        
        if ($userId > 0) {
            $conditions[] = 'user_id = ?';
            $params[] = $userId;
        }
        
        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return $this->count($where, $params);
    }
}
