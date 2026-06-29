<?php
class OrderModel extends Model {
    protected $table = 'orders';
    
    public function findByOrderNo($orderNo) {
        return $this->whereFirst('order_no = ?', [$orderNo]);
    }
    
    public function getPendingOrders($excludeUserId = null) {
        $sql = "SELECT o.*, u.username as client_name, vt.name as video_type_name
                FROM {prefix}{$this->table} o
                LEFT JOIN {prefix}users u ON o.user_id = u.id
                LEFT JOIN {prefix}video_types vt ON o.video_type_id = vt.id
                WHERE o.status = 'pending'";
        $params = [];
        
        if ($excludeUserId) {
            $sql .= " AND o.user_id != ?";
            $params[] = $excludeUserId;
        }
        
        $sql .= " ORDER BY o.created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getAcceptedOrders($editorId) {
        $sql = "SELECT * FROM {prefix}{$this->table} 
                WHERE editor_id = ? AND status IN ('accepted', 'in_progress', 'revision')
                ORDER BY deadline ASC";
        return $this->db->fetchAll($sql, [$editorId]);
    }
    
    public function getCompletedOrders($editorId) {
        return $this->where('editor_id = ? AND status = ?', [$editorId, 'completed'], 'completed_at DESC');
    }
    
    public function getUserOrders($userId) {
        return $this->where('user_id = ?', [$userId], 'created_at DESC');
    }
    
    public function getByStatus($status) {
        return $this->where('status = ?', [$status], 'created_at DESC');
    }
    
    public function getByDateRange($startDate, $endDate) {
        $sql = "SELECT * FROM {prefix}{$this->table} 
                WHERE (start_date BETWEEN ? AND ?) 
                   OR (deadline BETWEEN ? AND ?)
                   OR (start_date <= ? AND deadline >= ?)
                ORDER BY deadline ASC";
        $params = [$startDate, $endDate, $startDate, $endDate, $startDate, $endDate];
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getCalendarEvents($userId = null, $userLevel = 0) {
        $sql = "SELECT o.*, u.username as client_name, e.username as editor_name,
                       vt.name as video_type_name
                FROM {prefix}{$this->table} o
                LEFT JOIN {prefix}users u ON o.user_id = u.id
                LEFT JOIN {prefix}users e ON o.editor_id = e.id
                LEFT JOIN {prefix}video_types vt ON o.video_type_id = vt.id";
        
        $params = [];
        $conditions = [];
        
        $conditions[] = "o.status NOT IN ('completed', 'cancelled')";
        
        $today = date('Y-m-d');
        
        if ($userLevel < 4) {
            if ($userLevel == 3) {
                $conditions[] = '(o.editor_id = ? AND o.status IN ("accepted", "in_progress", "revision"))';
                $conditions[] = 'o.deadline >= ?';
                $params[] = $userId;
                $params[] = $today;
            } else {
                $conditions[] = '(o.user_id = ?)';
                $conditions[] = 'o.deadline >= ?';
                $params[] = $userId;
                $params[] = $today;
            }
        }
        
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        
        $sql .= ' ORDER BY o.start_date ASC';
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getUpcomingOrders($userId = null, $userLevel = 0, $limit = 10) {
        $sql = "SELECT o.*, u.username as client_name, e.username as editor_name
                FROM {prefix}{$this->table} o
                LEFT JOIN {prefix}users u ON o.user_id = u.id
                LEFT JOIN {prefix}users e ON o.editor_id = e.id";
        
        $params = [];
        $conditions = ["o.status NOT IN ('completed', 'cancelled')"];
        
        if ($userLevel < 4) {
            if ($userLevel == 3) {
                $conditions[] = '(o.editor_id = ? OR (o.status = "pending" AND o.user_id != ?))';
                $params[] = $userId;
                $params[] = $userId;
            } else {
                $conditions[] = '(o.user_id = ? OR o.editor_id = ?)';
                $params[] = $userId;
                $params[] = $userId;
            }
        }
        
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
        $sql .= ' ORDER BY o.deadline ASC LIMIT ' . intval($limit);
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getStatistics() {
        return [
            'total' => $this->count(),
            'pending' => $this->count('status = ?', ['pending']),
            'accepted' => $this->count('status = ?', ['accepted']),
            'in_progress' => $this->count('status = ?', ['in_progress']),
            'completed' => $this->count('status = ?', ['completed']),
            'cancelled' => $this->count('status = ?', ['cancelled']),
            'revision' => $this->count('status = ?', ['revision'])
        ];
    }
    
    public function getRecentOrders($limit = 10) {
        $sql = "SELECT o.*, u.username as client_name, e.username as editor_name
                FROM {prefix}{$this->table} o
                LEFT JOIN {prefix}users u ON o.user_id = u.id
                LEFT JOIN {prefix}users e ON o.editor_id = e.id
                ORDER BY o.created_at DESC
                LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }
    
    public function acceptOrder($orderId, $editorId) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        if ($order['user_id'] == $editorId) {
            return false;
        }
        
        if ($order['status'] !== 'pending') {
            return false;
        }
        
        return $this->update($orderId, [
            'editor_id' => $editorId,
            'status' => 'accepted',
            'accepted_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function submitQuote($orderId, $price) {
        return $this->update($orderId, [
            'quoted_price' => $price,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function confirmPrice($orderId, $finalPrice, $couponId = null, $discount = 0) {
        return $this->update($orderId, [
            'final_price' => $finalPrice,
            'coupon_id' => $couponId,
            'discount' => $discount,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function startProgress($orderId) {
        return $this->update($orderId, [
            'status' => 'in_progress',
            'started_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function requestCompletion($orderId, $deliveryUrl = null) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        $updateData = [
            'status' => 'in_progress',
            'completion_requested_at' => date('Y-m-d H:i:s'),
            'auto_complete_at' => date('Y-m-d H:i:s', strtotime('+24 hours')),
            'delivery_url' => $deliveryUrl,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($order['status'] === 'revision') {
            $updateData['revision_reason'] = null;
        }
        
        return $this->update($orderId, $updateData);
    }
    
    public function confirmCompletion($orderId) {
        return $this->update($orderId, [
            'status' => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
            'auto_complete_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function requestRevision($orderId, $reason) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        $userModel = new UserModel();
        $user = $userModel->find($order['user_id']);
        
        $maxRevisions = ($user && $user['level'] == 2) ? 10 : 2;
        
        if ($order['revision_count'] >= $maxRevisions) {
            return false;
        }
        
        return $this->update($orderId, [
            'status' => 'revision',
            'revision_reason' => $reason,
            'revision_at' => date('Y-m-d H:i:s'),
            'revision_count' => $order['revision_count'] + 1,
            'completion_requested_at' => null,
            'auto_complete_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function cancelByClient($orderId, $reason = null) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        if (!in_array($order['status'], ['pending', 'accepted'])) {
            return false;
        }
        
        return $this->update($orderId, [
            'status' => 'cancelled',
            'cancelled_at' => date('Y-m-d H:i:s'),
            'cancel_reason' => $reason,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function requestCancel($orderId, $userId, $reason, $hasDispute = false) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        if (!in_array($order['status'], ['in_progress', 'revision'])) {
            return false;
        }
        
        return $this->update($orderId, [
            'cancel_request_at' => date('Y-m-d H:i:s'),
            'cancel_request_by' => $userId,
            'cancel_request_reason' => $reason,
            'has_dispute' => $hasDispute ? 1 : 0,
            'dispute_reason' => $hasDispute ? $reason : null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function approveCancel($orderId) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        $laborFee = $this->calculateLaborFee($order);
        
        return $this->update($orderId, [
            'status' => 'cancelled',
            'cancelled_at' => date('Y-m-d H:i:s'),
            'editor_labor_fee' => $laborFee,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function rejectCancel($orderId) {
        return $this->update($orderId, [
            'cancel_request_at' => null,
            'cancel_request_by' => null,
            'cancel_request_reason' => null,
            'has_dispute' => 0,
            'dispute_reason' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function calculateLaborFee($order) {
        if (empty($order['started_at']) || empty($order['deadline'])) {
            return 0;
        }
        
        $totalDays = ceil((strtotime($order['deadline']) - strtotime($order['started_at'])) / 86400);
        if ($totalDays <= 0) $totalDays = 1;
        
        $actualDays = ceil((time() - strtotime($order['started_at'])) / 86400);
        if ($actualDays <= 0) $actualDays = 1;
        if ($actualDays > $totalDays) $actualDays = $totalDays;
        
        $price = $order['final_price'] ?? $order['quoted_price'] ?? $order['price'];
        
        return round($price * ($actualDays / $totalDays), 2);
    }
    
    public function releaseDispute($orderId, $toEditor = true) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        return $this->update($orderId, [
            'dispute_resolved' => 1,
            'dispute_resolution' => $toEditor ? '款项已支付给剪辑师' : '款项已退还给顾客',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function getDisputedOrders() {
        $sql = "SELECT o.*, u.username as client_name, e.username as editor_name
                FROM {prefix}{$this->table} o
                LEFT JOIN {prefix}users u ON o.user_id = u.id
                LEFT JOIN {prefix}users e ON o.editor_id = e.id
                WHERE o.has_dispute = 1 AND o.dispute_resolved = 0
                ORDER BY o.cancel_request_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    public function getAutoCompleteOrders() {
        $sql = "SELECT * FROM {prefix}{$this->table}
                WHERE status = 'in_progress'
                  AND auto_complete_at IS NOT NULL
                  AND auto_complete_at <= ?";
        return $this->db->fetchAll($sql, [date('Y-m-d H:i:s')]);
    }
    
    public function canAccept($orderId, $editorId) {
        $order = $this->find($orderId);
        if (!$order) return false;
        
        if ($order['user_id'] == $editorId) {
            return false;
        }
        
        if ($order['status'] !== 'pending') {
            return false;
        }
        
        return true;
    }
    
    public function canCancel($order, $userId, $userLevel) {
        if ($userLevel >= 4) {
            return true;
        }
        
        if ($order['user_id'] == $userId) {
            if (in_array($order['status'], ['pending', 'accepted'])) {
                return true;
            }
            if (in_array($order['status'], ['in_progress', 'revision']) && empty($order['cancel_request_at'])) {
                return true;
            }
        }
        
        if ($order['editor_id'] == $userId && $userLevel >= 3) {
            if ($order['status'] === 'accepted') {
                return true;
            }
        }
        
        return false;
    }
    
    public function getOrderWithDetails($orderId) {
        $sql = "SELECT o.*, 
                       u.username as client_name, u.email as client_email, u.level as client_level,
                       e.username as editor_name, e.email as editor_email,
                       vt.name as video_type_name,
                       a.name as ability_name,
                       c.code as coupon_code, c.name as coupon_name
                FROM {prefix}{$this->table} o
                LEFT JOIN {prefix}users u ON o.user_id = u.id
                LEFT JOIN {prefix}users e ON o.editor_id = e.id
                LEFT JOIN {prefix}video_types vt ON o.video_type_id = vt.id
                LEFT JOIN {prefix}abilities a ON o.ability_id = a.id
                LEFT JOIN {prefix}coupons c ON o.coupon_id = c.id
                WHERE o.id = ?";
        return $this->db->fetch($sql, [$orderId]);
    }
}
