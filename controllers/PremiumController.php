<?php
class PremiumController extends Controller {
    private $userModel;
    private $transactionModel;
    private $couponModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->transactionModel = new TransactionModel();
        $this->couponModel = new CouponModel();
    }
    
    public function index() {
        $this->requireAuth();
        
        $user = $this->userModel->find(Auth::id());
        
        $this->view('premium/index', [
            'user' => $user
        ]);
    }
    
    public function purchase() {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $plan = $_POST['plan'] ?? '';
        $couponCode = trim($_POST['coupon_code'] ?? '');
        
        $plans = [
            '1month' => ['duration' => 1, 'price' => 30, 'name' => '1个月'],
            '3months' => ['duration' => 3, 'price' => 75, 'name' => '3个月'],
            '1year' => ['duration' => 12, 'price' => 240, 'name' => '1年']
        ];
        
        if (!isset($plans[$plan])) {
            json_response(['success' => false, 'message' => '无效的套餐']);
            return;
        }
        
        $selectedPlan = $plans[$plan];
        $price = $selectedPlan['price'];
        $discount = 0;
        $couponId = null;
        
        if ($couponCode) {
            $coupon = $this->couponModel->findByCode($couponCode);
            if ($coupon && $this->couponModel->canUse($coupon['id'], Auth::id())) {
                if ($coupon['status'] !== 'active') {
                    json_response(['success' => false, 'message' => '优惠券已失效']);
                    return;
                }
                
                $now = time();
                if ($coupon['start_at'] && strtotime($coupon['start_at']) > $now) {
                    json_response(['success' => false, 'message' => '优惠券尚未生效']);
                    return;
                }
                
                if ($coupon['expire_at'] && strtotime($coupon['expire_at']) < $now) {
                    json_response(['success' => false, 'message' => '优惠券已过期']);
                    return;
                }
                
                if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
                    json_response(['success' => false, 'message' => '优惠券已被领完']);
                    return;
                }
                
                if ($price < $coupon['min_amount']) {
                    json_response(['success' => false, 'message' => "订单金额需满 ¥{$coupon['min_amount']} 才能使用"]);
                    return;
                }
                
                if ($coupon['type'] === 'fixed') {
                    $discount = min($coupon['value'], $price);
                } else {
                    $discount = $price * $coupon['value'] / 100;
                    if ($coupon['max_discount']) {
                        $discount = min($discount, $coupon['max_discount']);
                    }
                }
                $discount = round($discount, 2);
                $couponId = $coupon['id'];
            } else {
                json_response(['success' => false, 'message' => '优惠券无效或已使用']);
                return;
            }
        }
        
        $finalPrice = $price - $discount;
        
        $user = $this->userModel->find(Auth::id());
        if ($user['balance'] < $finalPrice) {
            json_response(['success' => false, 'message' => '余额不足，请先充值']);
            return;
        }
        
        $balanceBefore = $user['balance'];
        
        $this->userModel->update(Auth::id(), [
            'balance' => $user['balance'] - $finalPrice
        ]);
        
        $currentExpire = $user['premium_expire_at'] ? strtotime($user['premium_expire_at']) : time();
        if ($currentExpire < time()) {
            $currentExpire = time();
        }
        $newExpire = date('Y-m-d H:i:s', strtotime("+{$selectedPlan['duration']} months", $currentExpire));
        
        $this->userModel->update(Auth::id(), [
            'level' => 2,
            'premium_expire_at' => $newExpire
        ]);
        
        if ($couponId) {
            $this->couponModel->useCoupon($couponId, Auth::id(), 0);
        }
        
        $this->transactionModel->create([
            'user_id' => Auth::id(),
            'type' => 'expense',
            'amount' => $finalPrice,
            'balance_before' => $balanceBefore,
            'balance_after' => $user['balance'] - $finalPrice,
            'description' => "购买高级会员 - {$selectedPlan['name']}" . ($discount > 0 ? " (优惠¥{$discount})" : ''),
            'status' => 'completed',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'premium_purchase', "购买高级会员 {$selectedPlan['name']}，支付 ¥{$finalPrice}");
        
        json_response([
            'success' => true, 
            'message' => "购买成功！高级会员有效期至 " . date('Y-m-d', strtotime($newExpire)),
            'expire_at' => $newExpire
        ]);
    }
    
    public function checkCoupon() {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $code = trim($_POST['code'] ?? '');
        $plan = $_POST['plan'] ?? '';
        
        if (empty($code)) {
            json_response(['success' => false, 'message' => '请输入优惠券代码']);
            return;
        }
        
        $plans = [
            '1month' => 30,
            '3months' => 75,
            '1year' => 240
        ];
        
        $price = $plans[$plan] ?? 0;
        
        $coupon = $this->couponModel->findByCode($code);
        
        if (!$coupon) {
            json_response(['success' => false, 'message' => '优惠券不存在']);
            return;
        }
        
        if ($coupon['status'] !== 'active') {
            json_response(['success' => false, 'message' => '优惠券已失效']);
            return;
        }
        
        $now = time();
        if ($coupon['start_at'] && strtotime($coupon['start_at']) > $now) {
            json_response(['success' => false, 'message' => '优惠券尚未生效']);
            return;
        }
        
        if ($coupon['expire_at'] && strtotime($coupon['expire_at']) < $now) {
            json_response(['success' => false, 'message' => '优惠券已过期']);
            return;
        }
        
        if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
            json_response(['success' => false, 'message' => '优惠券已被领完']);
            return;
        }
        
        if (!$this->couponModel->canUse($coupon['id'], Auth::id())) {
            json_response(['success' => false, 'message' => '您已使用过此优惠券']);
            return;
        }
        
        if ($price < $coupon['min_amount']) {
            json_response(['success' => false, 'message' => "订单金额需满 ¥{$coupon['min_amount']} 才能使用"]);
            return;
        }
        
        $discount = 0;
        if ($coupon['type'] === 'fixed') {
            $discount = min($coupon['value'], $price);
        } else {
            $discount = $price * $coupon['value'] / 100;
            if ($coupon['max_discount']) {
                $discount = min($discount, $coupon['max_discount']);
            }
        }
        
        $discount = round($discount, 2);
        
        json_response([
            'success' => true,
            'message' => "优惠券可用，优惠 ¥{$discount}",
            'discount' => $discount
        ]);
    }
}
