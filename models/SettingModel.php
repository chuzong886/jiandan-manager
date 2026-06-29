<?php
class SettingModel extends Model {
    protected $table = 'system_configs';
    protected $primaryKey = 'id';
    
    private $cache = [];
    
    public function get($key, $default = null) {
        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }
        
        $result = $this->whereFirst('config_key = ?', [$key]);
        $value = $result ? $result['config_value'] : $default;
        
        $this->cache[$key] = $value;
        return $value;
    }
    
    public function set($key, $value) {
        $data = [
            'config_value' => $value,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $existing = $this->whereFirst('config_key = ?', [$key]);
        
        if ($existing) {
            $this->db->query(
                "UPDATE {prefix}{$this->table} SET config_value = ?, updated_at = ? WHERE config_key = ?",
                [$value, $data['updated_at'], $key]
            );
        } else {
            $data['config_key'] = $key;
            $data['config_label'] = $key;
            $data['config_type'] = 'string';
            $data['config_description'] = '';
            $data['is_public'] = 0;
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert($this->table, $data);
        }
        
        $this->cache[$key] = $value;
        return true;
    }
    
    public function getAll() {
        $results = $this->findAll();
        $settings = [];
        
        foreach ($results as $row) {
            $settings[$row['config_key']] = $row['config_value'];
        }
        
        return $settings;
    }
    
    public function delete($key) {
        unset($this->cache[$key]);
        return $this->db->delete($this->table, 'config_key = ?', [$key]);
    }
}
