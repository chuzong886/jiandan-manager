<?php
class AbilityModel extends Model {
    protected $table = 'abilities';
    
    public function getAllAbilities() {
        return $this->where('status = ?', ['active'], 'name ASC');
    }
    
    public function getByVideoType($videoTypeId) {
        return $this->where('video_type_id = ?', [$videoTypeId], 'name ASC');
    }
    
    public function getActiveByVideoType($videoTypeId) {
        return $this->where('video_type_id = ? AND status = ?', [$videoTypeId, 'active'], 'name ASC');
    }
    
    public function getWithVideoType() {
        $sql = "SELECT a.*, vt.name as video_type_name
                FROM {prefix}{$this->table} a
                LEFT JOIN {prefix}video_types vt ON a.video_type_id = vt.id
                ORDER BY vt.name ASC, a.name ASC";
        return $this->db->fetchAll($sql);
    }
    
    public function getEditorAbilities($editorId) {
        $sql = "SELECT a.*, vt.name as video_type_name, ea.editor_id
                FROM {prefix}{$this->table} a
                LEFT JOIN {prefix}video_types vt ON a.video_type_id = vt.id
                LEFT JOIN {prefix}editor_abilities ea ON a.id = ea.ability_id AND ea.editor_id = ?
                WHERE ea.editor_id IS NOT NULL
                ORDER BY vt.name ASC, a.name ASC";
        return $this->db->fetchAll($sql, [$editorId]);
    }
    
    public function setEditorAbilities($editorId, $abilityIds) {
        $this->db->query("DELETE FROM {prefix}editor_abilities WHERE editor_id = ?", [$editorId]);
        
        foreach ($abilityIds as $abilityId) {
            $this->db->insert('editor_abilities', [
                'editor_id' => $editorId,
                'ability_id' => $abilityId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        return true;
    }
    
    public function updateEditorAbilities($editorId, $abilityIds) {
        return $this->setEditorAbilities($editorId, $abilityIds);
    }
}
