<?php
class TicketModel extends Model {
    protected $table = 'tickets';
    
    public function getUserTickets($userId, $page = 1, $perPage = 20) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT t.*, u.username as assigned_to_name
                FROM {prefix}{$this->table} t
                LEFT JOIN {prefix}users u ON t.assigned_to = u.id
                WHERE t.user_id = ?
                ORDER BY t.created_at DESC
                LIMIT {$perPage} OFFSET {$offset}";
        
        $data = $this->db->fetchAll($sql, [$userId]);
        
        $countSql = "SELECT COUNT(*) as count FROM {prefix}{$this->table} WHERE user_id = ?";
        $total = $this->db->fetch($countSql, [$userId])['count'];
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }
    
    public function getAssignedTickets($userId, $page = 1, $perPage = 20) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT t.*, u.username as user_name
                FROM {prefix}{$this->table} t
                LEFT JOIN {prefix}users u ON t.user_id = u.id
                WHERE t.assigned_to = ?
                ORDER BY t.created_at DESC
                LIMIT {$perPage} OFFSET {$offset}";
        
        $data = $this->db->fetchAll($sql, [$userId]);
        
        $countSql = "SELECT COUNT(*) as count FROM {prefix}{$this->table} WHERE assigned_to = ?";
        $total = $this->db->fetch($countSql, [$userId])['count'];
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }
    
    public function getAllTickets($page = 1, $perPage = 20, $status = '') {
        $offset = ($page - 1) * $perPage;
        $params = [];
        
        $sql = "SELECT t.*, u.username as user_name, a.username as assigned_to_name
                FROM {prefix}{$this->table} t
                LEFT JOIN {prefix}users u ON t.user_id = u.id
                LEFT JOIN {prefix}users a ON t.assigned_to = a.id";
        
        if ($status) {
            $sql .= " WHERE t.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY t.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        
        $data = $this->db->fetchAll($sql, $params);
        
        $countSql = "SELECT COUNT(*) as count FROM {prefix}{$this->table}";
        $countParams = [];
        if ($status) {
            $countSql .= " WHERE status = ?";
            $countParams[] = $status;
        }
        $total = $this->db->fetch($countSql, $countParams)['count'];
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }
    
    public function getTicketWithDetails($id) {
        $sql = "SELECT t.*, u.username as user_name, u.email as user_email,
                       a.username as assigned_to_name
                FROM {prefix}{$this->table} t
                LEFT JOIN {prefix}users u ON t.user_id = u.id
                LEFT JOIN {prefix}users a ON t.assigned_to = a.id
                WHERE t.id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function getTicketReplies($ticketId, $userId = null, $userLevel = null) {
        $sql = "SELECT r.*, u.username as user_name, u.level as user_level
                FROM {prefix}ticket_replies r
                LEFT JOIN {prefix}users u ON r.user_id = u.id
                WHERE r.ticket_id = ?";
        
        $params = [$ticketId];
        
        if ($userLevel !== null && $userLevel < 3) {
            $sql .= " AND (r.is_internal = 0 OR r.user_id = ?)";
            $params[] = $userId;
        }
        
        $sql .= " ORDER BY r.created_at ASC";
        return $this->db->fetchAll($sql, $params);
    }
    
    public function addReply($ticketId, $userId, $content, $isInternal = false) {
        $replyData = [
            'ticket_id' => $ticketId,
            'user_id' => $userId,
            'content' => $content,
            'is_internal' => $isInternal ? 1 : 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->insert('ticket_replies', $replyData);
    }
    
    public function assignTicket($ticketId, $assignedTo) {
        return $this->update($ticketId, [
            'assigned_to' => $assignedTo,
            'status' => 'in_progress',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function closeTicket($ticketId) {
        return $this->update($ticketId, [
            'status' => 'closed',
            'closed_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function reopenTicket($ticketId) {
        return $this->update($ticketId, [
            'status' => 'open',
            'closed_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function getPendingTicketsCount() {
        $sql = "SELECT COUNT(*) as count FROM {prefix}{$this->table} WHERE status = 'open'";
        $result = $this->db->fetch($sql);
        return (int)$result['count'];
    }
    
    public function getMyPendingTicketsCount($userId) {
        $sql = "SELECT COUNT(*) as count FROM {prefix}{$this->table} 
                WHERE assigned_to = ? AND status = 'in_progress'";
        $result = $this->db->fetch($sql, [$userId]);
        return (int)$result['count'];
    }
}