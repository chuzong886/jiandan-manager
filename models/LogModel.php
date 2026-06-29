<?php
class LogModel extends Model {
    protected $table = 'logs';
    
    public function getUserLogs($userId, $limit = 100) {
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE user_id = ? ORDER BY created_at DESC LIMIT {$limit}";
        return $this->db->fetchAll($sql, [$userId]);
    }
    
    public function getRecentLogs($limit = 100) {
        $sql = "SELECT l.*, u.username
                FROM {prefix}{$this->table} l
                LEFT JOIN {prefix}users u ON l.user_id = u.id
                ORDER BY l.created_at DESC
                LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }
    
    public function getByAction($action, $limit = 100) {
        $sql = "SELECT l.*, u.username
                FROM {prefix}{$this->table} l
                LEFT JOIN {prefix}users u ON l.user_id = u.id
                WHERE l.action = ?
                ORDER BY l.created_at DESC
                LIMIT {$limit}";
        return $this->db->fetchAll($sql, [$action]);
    }
    
    public function log($userId, $action, $details = '') {
        return $this->create([
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip' => get_client_ip(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
