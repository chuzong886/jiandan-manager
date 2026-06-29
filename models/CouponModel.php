<?php
class CouponModel extends Model {
    protected $table = 'coupons';
    
    public function findByCode($code) {
        return $this->whereFirst('code = ?', [$code]);
    }
    
    public function getActive() {
        return $this->where('status = ? AND (expire_at IS NULL OR expire_at > ?)', ['active', date('Y-m-d H:i:s')], 'created_at DESC');
    }
    
    public function isValid($code) {
        $coupon = $this->findByCode($code);
        
        if (!$coupon) {
            return false;
        }
        
        if ($coupon['status'] !== 'active') {
            return false;
        }
        
        if ($coupon['expire_at'] && strtotime($coupon['expire_at']) < time()) {
            return false;
        }
        
        if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
            return false;
        }
        
        return $coupon;
    }
    
    public function useCoupon($couponId, $userId, $orderId = null) {
        $sql = "UPDATE {prefix}{$this->table} SET used_count = used_count + 1 WHERE id = ?";
        $this->db->query($sql, [$couponId]);
        
        $sql = "INSERT INTO {prefix}user_coupons (user_id, coupon_id, order_id, used_at, created_at) VALUES (?, ?, ?, ?, ?)";
        return $this->db->query($sql, [$userId, $couponId, $orderId, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]);
    }
    
    public function canUse($couponId, $userId) {
        $sql = "SELECT COUNT(*) as count FROM {prefix}user_coupons WHERE coupon_id = ? AND user_id = ?";
        $result = $this->db->fetch($sql, [$couponId, $userId]);
        $count = $result['count'] ?? 0;
        
        $coupon = $this->find($couponId);
        if (!$coupon) {
            return false;
        }
        
        if ($coupon['user_limit'] > 0) {
            return $count < $coupon['user_limit'];
        }
        
        return true;
    }
    
    public function generateCode($length = 8) {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $chars[rand(0, strlen($chars) - 1)];
            }
        } while ($this->findByCode($code));
        
        return $code;
    }
}
