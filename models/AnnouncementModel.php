<?php
class AnnouncementModel extends Model {
    protected $table = 'announcements';
    
    public function getActiveAnnouncements($limit = 5, $userLevel = 1) {
        $now = date('Y-m-d H:i:s');
        
        $visibilityConditions = $this->getVisibilityConditions($userLevel);
        
        $sql = "SELECT a.*, u.username as author_name
                FROM {prefix}{$this->table} a
                LEFT JOIN {prefix}users u ON a.author_id = u.id
                WHERE a.is_active = 1
                  AND (a.start_at IS NULL OR a.start_at <= ?)
                  AND (a.end_at IS NULL OR a.end_at >= ?)
                  AND ({$visibilityConditions})
                ORDER BY a.is_pinned DESC, a.created_at DESC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$now, $now, $limit]);
    }
    
    private function getVisibilityConditions($userLevel) {
        $conditions = ["a.visible_to = 'all'"];
        
        if ($userLevel >= 1) {
            $conditions[] = "a.visible_to = 'member'";
        }
        
        if ($userLevel >= 2) {
            $conditions[] = "a.visible_to = 'premium'";
        }
        
        if ($userLevel >= 3) {
            $conditions[] = "a.visible_to = 'editor'";
        }
        
        return implode(' OR ', $conditions);
    }
    
    public function getAllAnnouncements($limit = 20, $offset = 0) {
        $sql = "SELECT a.*, u.username as author_name
                FROM {prefix}{$this->table} a
                LEFT JOIN {prefix}users u ON a.author_id = u.id
                ORDER BY a.is_pinned DESC, a.created_at DESC
                LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    public function countAll() {
        return $this->count();
    }
    
    public function createAnnouncement($data) {
        return $this->create([
            'title' => $data['title'],
            'content' => $data['content'],
            'type' => $data['type'] ?? 'info',
            'is_pinned' => $data['is_pinned'] ?? 0,
            'is_active' => $data['is_active'] ?? 1,
            'visible_to' => $data['visible_to'] ?? 'all',
            'author_id' => $data['author_id'],
            'start_at' => $data['start_at'] ?? null,
            'end_at' => $data['end_at'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function updateAnnouncement($id, $data) {
        $updateData = [];
        if (isset($data['title'])) $updateData['title'] = $data['title'];
        if (isset($data['content'])) $updateData['content'] = $data['content'];
        if (isset($data['type'])) $updateData['type'] = $data['type'];
        if (isset($data['is_pinned'])) $updateData['is_pinned'] = $data['is_pinned'];
        if (isset($data['is_active'])) $updateData['is_active'] = $data['is_active'];
        if (isset($data['visible_to'])) $updateData['visible_to'] = $data['visible_to'];
        if (isset($data['start_at'])) $updateData['start_at'] = $data['start_at'];
        if (isset($data['end_at'])) $updateData['end_at'] = $data['end_at'];
        $updateData['updated_at'] = date('Y-m-d H:i:s');
        
        return $this->update($id, $updateData);
    }
    
    public function togglePin($id) {
        $announcement = $this->find($id);
        if (!$announcement) return false;
        
        return $this->update($id, [
            'is_pinned' => $announcement['is_pinned'] ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function toggleActive($id) {
        $announcement = $this->find($id);
        if (!$announcement) return false;
        
        return $this->update($id, [
            'is_active' => $announcement['is_active'] ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}
