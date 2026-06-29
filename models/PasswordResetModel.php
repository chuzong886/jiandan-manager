<?php
class PasswordResetModel extends Model {
    protected $table = 'password_resets';
    
    public function createToken($email) {
        $this->db->query("DELETE FROM {prefix}{$this->table} WHERE email = ?", [$email]);
        
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $this->create([
            'email' => $email,
            'token' => $token,
            'expires_at' => $expires,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return $token;
    }
    
    public function findByToken($token) {
        return $this->whereFirst('token = ? AND expires_at > ?', [$token, date('Y-m-d H:i:s')]);
    }
    
    public function deleteToken($token) {
        return $this->db->delete($this->table, 'token = ?', [$token]);
    }
    
    public function deleteExpired() {
        return $this->db->delete($this->table, 'expires_at < ?', [date('Y-m-d H:i:s')]);
    }
}
