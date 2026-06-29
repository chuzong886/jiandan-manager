<?php
class CouponController extends Controller {
    private $couponModel;
    
    public function __construct() {
        $this->couponModel = new CouponModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $conditions = '1=1';
        $params = [];
        
        if ($status) {
            $conditions .= ' AND status = ?';
            $params[] = $status;
        }
        
        $result = $this->couponModel->paginate($page, $perPage, $conditions, $params, 'created_at DESC');
        
        $this->view('admin/coupons/index', [
            'coupons' => $result['data'],
            'page' => $result['page'],
            'lastPage' => $result['last_page'],
            'total' => $result['total'],
            'status' => $status
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $this->view('admin/coupons/create');
    }
    
    public function store() {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'name' => 'required|min:2|max:100',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/admin/coupons/create');
        }
        
        $code = $_POST['code'] ?: $this->couponModel->generateCode();
        
        if ($this->couponModel->findByCode($code)) {
            Session::flash('error', '优惠券代码已存在');
            Session::flash('old', $_POST);
            redirect('/admin/coupons/create');
        }
        
        $this->couponModel->create([
            'code' => $code,
            'name' => $_POST['name'],
            'type' => $_POST['type'],
            'value' => $_POST['value'],
            'min_amount' => $_POST['min_amount'] ?? 0,
            'max_discount' => $_POST['max_discount'] ?: null,
            'usage_limit' => $_POST['usage_limit'] ?: null,
            'used_count' => 0,
            'user_limit' => $_POST['user_limit'] ?? 1,
            'start_at' => $_POST['start_at'] ?: null,
            'expire_at' => $_POST['expire_at'] ?: null,
            'status' => $_POST['status'] ?? 'active',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'coupon_create', "创建优惠券: {$code}");
        
        Session::flash('success', '优惠券创建成功');
        redirect('/admin/coupons');
    }
    
    public function edit($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $coupon = $this->couponModel->find($id);
        
        if (!$coupon) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $this->view('admin/coupons/edit', [
            'coupon' => $coupon
        ]);
    }
    
    public function update($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $coupon = $this->couponModel->find($id);
        
        if (!$coupon) {
            Session::flash('error', '优惠券不存在');
            redirect('/admin/coupons');
            return;
        }
        
        $this->couponModel->update($id, [
            'name' => $_POST['name'],
            'type' => $_POST['type'],
            'value' => $_POST['value'],
            'min_amount' => $_POST['min_amount'] ?? 0,
            'max_discount' => $_POST['max_discount'] ?: null,
            'usage_limit' => $_POST['usage_limit'] ?: null,
            'user_limit' => $_POST['user_limit'] ?? 1,
            'start_at' => $_POST['start_at'] ?: null,
            'expire_at' => $_POST['expire_at'] ?: null,
            'status' => $_POST['status'] ?? 'active'
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'coupon_update', "更新优惠券: {$coupon['code']}");
        
        Session::flash('success', '优惠券更新成功');
        redirect('/admin/coupons/' . $id . '/edit');
    }
    
    public function delete($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (Auth::level() < 4) {
            json_response(['success' => false, 'message' => '权限不足']);
            return;
        }
        
        $coupon = $this->couponModel->find($id);
        
        if (!$coupon) {
            json_response(['success' => false, 'message' => '优惠券不存在']);
            return;
        }
        
        $this->couponModel->delete($id);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'coupon_delete', "删除优惠券: {$coupon['code']}");
        
        json_response(['success' => true, 'message' => '优惠券已删除']);
    }
    
    public function check() {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $code = trim($_POST['code'] ?? '');
        $orderId = intval($_POST['order_id'] ?? 0);
        
        if (empty($code)) {
            json_response(['success' => false, 'message' => '请输入优惠券代码']);
            return;
        }
        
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
        
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['user_id'] !== Auth::id()) {
            json_response(['success' => false, 'message' => '无权使用此订单的优惠券']);
            return;
        }
        
        if ($order['status'] !== 'accepted') {
            json_response(['success' => false, 'message' => '订单状态不允许使用优惠券']);
            return;
        }
        
        $orderAmount = $order['quoted_price'] ?? $order['price'] ?? 0;
        
        if ($orderAmount <= 0) {
            json_response(['success' => false, 'message' => '订单金额无效']);
            return;
        }
        
        if ($orderAmount < $coupon['min_amount']) {
            json_response(['success' => false, 'message' => "订单金额需满 ¥{$coupon['min_amount']} 才能使用"]);
            return;
        }
        
        $discount = 0;
        if ($coupon['type'] === 'fixed') {
            $discount = min($coupon['value'], $orderAmount);
        } else {
            $discount = $orderAmount * $coupon['value'] / 100;
            if ($coupon['max_discount']) {
                $discount = min($discount, $coupon['max_discount']);
            }
        }
        
        $discount = round($discount, 2);
        
        json_response([
            'success' => true,
            'message' => "优惠券可用，优惠 ¥{$discount}",
            'discount' => $discount,
            'coupon_id' => $coupon['id']
        ]);
    }
}
