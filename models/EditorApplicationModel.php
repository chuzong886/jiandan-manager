<?php
class EditorApplicationModel extends Model {
    protected $table = 'editor_applications';
    
    public function getPendingApplications($limit = 20, $offset = 0) {
        $sql = "SELECT e.*, u.username, u.email
                FROM {prefix}{$this->table} e
                LEFT JOIN {prefix}users u ON e.user_id = u.id
                WHERE e.status = 'pending'
                ORDER BY e.created_at DESC
                LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    public function getAllApplications($limit = 20, $offset = 0, $status = '') {
        $sql = "SELECT e.*, u.username, u.email
                FROM {prefix}{$this->table} e
                LEFT JOIN {prefix}users u ON e.user_id = u.id";
        
        $params = [];
        if ($status) {
            $sql .= " WHERE e.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY e.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function countPending() {
        return $this->count("status = 'pending'");
    }
    
    public function countAll($status = '') {
        if ($status) {
            return $this->count("status = ?", [$status]);
        }
        return $this->count();
    }
    
    public function hasPendingApplication($userId) {
        return $this->count("user_id = ? AND status = 'pending'", [$userId]) > 0;
    }
    
    public function getUserApplication($userId) {
        return $this->whereFirst("user_id = ? ORDER BY created_at DESC", [$userId]);
    }
    
    public function createApplication($data) {
        return $this->create([
            'user_id' => $data['user_id'],
            'name' => $data['name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'introduction' => $data['introduction'],
            'portfolio_url' => $data['portfolio_url'] ?? null,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function approve($id, $reviewerId) {
        return $this->update($id, [
            'status' => 'approved',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function reject($id, $reviewerId, $reason = '') {
        return $this->update($id, [
            'status' => 'rejected',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reject_reason' => $reason
        ]);
    }
}
