<?php
class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function find($id) {
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function findAll($orderBy = null) {
        $sql = "SELECT * FROM {prefix}{$this->table}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        return $this->db->fetchAll($sql);
    }
    
    public function where($conditions, $params = [], $orderBy = null) {
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE {$conditions}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        return $this->db->fetchAll($sql, $params);
    }
    
    public function whereFirst($conditions, $params = []) {
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE {$conditions} LIMIT 1";
        return $this->db->fetch($sql, $params);
    }
    
    public function create($data) {
        $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }
    
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update($this->table, $data, "{$this->primaryKey} = ?", [$id]);
    }
    
    public function delete($id) {
        return $this->db->delete($this->table, "{$this->primaryKey} = ?", [$id]);
    }
    
    public function count($conditions = '1=1', $params = []) {
        $sql = "SELECT COUNT(*) as count FROM {prefix}{$this->table} WHERE {$conditions}";
        $result = $this->db->fetch($sql, $params);
        return (int)$result['count'];
    }
    
    public function paginate($page = 1, $perPage = 20, $conditions = '1=1', $params = [], $orderBy = null) {
        $offset = ($page - 1) * $perPage;
        
        $countSql = "SELECT COUNT(*) as count FROM {prefix}{$this->table} WHERE {$conditions}";
        $total = $this->db->fetch($countSql, $params)['count'];
        
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE {$conditions}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";
        
        $data = $this->db->fetchAll($sql, $params);
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }
}
