<?php
class VideoTypeModel extends Model {
    protected $table = 'video_types';
    
    public function getActive() {
        return $this->where('status = ?', ['active'], 'sort_order ASC, name ASC');
    }
    
    public function getAllOrdered() {
        return $this->findAll('sort_order ASC, name ASC');
    }
    
    public function getWithPriceRange() {
        $sql = "SELECT vt.*, 
                       MIN(a.price) as min_price,
                       MAX(a.price) as max_price,
                       COUNT(a.id) as ability_count
                FROM {prefix}{$this->table} vt
                LEFT JOIN {prefix}abilities a ON vt.id = a.video_type_id
                GROUP BY vt.id
                ORDER BY vt.sort_order ASC, vt.name ASC";
        return $this->db->fetchAll($sql);
    }
}
