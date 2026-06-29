<?php
class OrderCommentModel extends Model {
    protected $table = 'order_comments';
    
    public function getOrderComments($orderId) {
        $sql = "SELECT oc.*, u.username, u.level
                FROM {prefix}{$this->table} oc
                LEFT JOIN {prefix}users u ON oc.user_id = u.id
                WHERE oc.order_id = ?
                ORDER BY oc.created_at ASC";
        return $this->db->fetchAll($sql, [$orderId]);
    }
    
    public function addComment($orderId, $userId, $content, $type = 'comment') {
        return $this->create([
            'order_id' => $orderId,
            'user_id' => $userId,
            'content' => $content,
            'type' => $type,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
