<?php
class OrderController extends Controller {
    private $orderModel;
    private $videoTypeModel;
    private $abilityModel;
    private $userModel;
    private $transactionModel;
    private $couponModel;
    
    public function __construct() {
        $this->orderModel = new OrderModel();
        $this->videoTypeModel = new VideoTypeModel();
        $this->abilityModel = new AbilityModel();
        $this->userModel = new UserModel();
        $this->transactionModel = new TransactionModel();
        $this->couponModel = new CouponModel();
    }
    
    public function index() {
        $this->requireAuth();
        
        $level = Auth::level();
        $userId = Auth::id();
        
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $conditions = '1=1';
        $params = [];
        
        if ($level < 4) {
            if ($level == 3) {
                $conditions = '(o.editor_id = ? OR (o.status = "pending" AND o.user_id != ?))';
                $params[] = $userId;
                $params[] = $userId;
            } else {
                $conditions = 'o.user_id = ?';
                $params[] = $userId;
            }
        }
        
        if ($status) {
            $conditions .= ' AND o.status = ?';
            $params[] = $status;
        }
        
        $sql = "SELECT o.*, u.username as client_name, e.username as editor_name,
                       vt.name as video_type_name
                FROM {prefix}orders o
                LEFT JOIN {prefix}users u ON o.user_id = u.id
                LEFT JOIN {prefix}users e ON o.editor_id = e.id
                LEFT JOIN {prefix}video_types vt ON o.video_type_id = vt.id
                WHERE {$conditions}
                ORDER BY o.created_at DESC";
        
        $db = Database::getInstance();
        $orders = $db->fetchAll($sql, $params);
        
        $total = count($orders);
        $lastPage = ceil($total / $perPage);
        $orders = array_slice($orders, ($page - 1) * $perPage, $perPage);
        
        $this->view('orders/index', [
            'orders' => $orders,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'status' => $status,
            'level' => $level
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        
        $videoTypes = $this->videoTypeModel->getActive();
        $preselectedDate = $_GET['date'] ?? '';
        $designatedEditorId = (int)($_GET['editor'] ?? 0);
        $designatedEditor = null;
        
        if ($designatedEditorId > 0) {
            $editor = $this->userModel->find($designatedEditorId);
            if ($editor && $editor['level'] == 3) {
                $designatedEditor = $editor;
            }
        }
        
        $this->view('orders/create', [
            'videoTypes' => $videoTypes,
            'preselectedDate' => $preselectedDate,
            'designatedEditor' => $designatedEditor
        ]);
    }
    
    public function store() {
        $this->requireAuth();
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'video_type_id' => 'required|numeric',
            'title' => 'required|min:3|max:200',
            'start_date' => 'required',
            'deadline' => 'required'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/orders/create');
        }
        
        $videoType = $this->videoTypeModel->find($_POST['video_type_id']);
        if (!$videoType) {
            Session::flash('error', '视频类型不存在');
            redirect('/orders/create');
        }
        
        $price = 0;
        $abilityId = null;
        if (!empty($_POST['ability_id'])) {
            $ability = $this->abilityModel->find($_POST['ability_id']);
            if ($ability) {
                $price = $ability['price'];
                $abilityId = (int)$_POST['ability_id'];
            }
        }
        
        $designatedEditor = null;
        if (!empty($_GET['editor']) || !empty($_POST['designated_editor_id'])) {
            $editorId = (int)($_POST['designated_editor_id'] ?? $_GET['editor']);
            $editor = $this->userModel->find($editorId);
            if ($editor && $editor['level'] == 3) {
                $designatedEditor = $editor;
            }
        }
        
        $orderData = [
            'order_no' => generate_order_no(),
            'user_id' => Auth::id(),
            'video_type_id' => (int)$_POST['video_type_id'],
            'ability_id' => $abilityId,
            'title' => $_POST['title'],
            'description' => $_POST['description'] ?? '',
            'requirements' => $_POST['requirements'] ?? '',
            'price' => $price,
            'start_date' => $_POST['start_date'],
            'deadline' => $_POST['deadline'],
            'suggested_deadline' => $_POST['suggested_deadline'] ?: null,
            'priority' => $_POST['priority'] ?? 'normal',
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if ($designatedEditor) {
            // 委托订单需要检查余额
            $user = $this->userModel->find(Auth::id());
            if ($user['balance'] < $price) {
                Session::flash('error', '余额不足，无法创建委托订单，请先充值');
                redirect('/orders/create');
                return;
            }
            
            $orderData['editor_id'] = $designatedEditor['id'];
            $orderData['status'] = 'accepted';
            $orderData['accepted_at'] = date('Y-m-d H:i:s');
        }
        
        $orderId = $this->orderModel->create($orderData);
        
        $logModel = new LogModel();
        if ($designatedEditor) {
            $logModel->log(Auth::id(), 'order_create', "创建委托订单 #{$orderId}，委托给 {$designatedEditor['username']}");
        } else {
            $logModel->log(Auth::id(), 'order_create', "创建订单 #{$orderId}");
        }
        
        Session::flash('success', $designatedEditor ? '委托订单创建成功，已自动分配给指定剪辑师' : '订单创建成功');
        redirect('/orders/' . $orderId);
    }
    
    public function show($id) {
        $this->requireAuth();
        
        $order = $this->orderModel->getOrderWithDetails($id);
        
        if (!$order) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $this->checkOrderAccess($order);
        
        $commentModel = new OrderCommentModel();
        $comments = $commentModel->getOrderComments($id);
        
        $user = $this->userModel->find(Auth::id());
        
        $maxRevisions = 2;
        if ($order['user_id'] == Auth::id()) {
            $client = $this->userModel->find($order['user_id']);
            if ($client && $client['level'] == 2) {
                $maxRevisions = 10;
            }
        }
        
        $db = Database::getInstance();
        $prefix = DB_PREFIX;
        $serviceFeeConfig = $db->fetch("SELECT config_value FROM {$prefix}system_configs WHERE config_key = 'service_fee_rate'");
        $serviceFeeRate = $serviceFeeConfig ? floatval($serviceFeeConfig['config_value']) : 0;
        
        $this->view('orders/show', [
            'order' => $order,
            'comments' => $comments,
            'user' => $user,
            'maxRevisions' => $maxRevisions,
            'serviceFeeRate' => $serviceFeeRate
        ]);
    }
    
    public function edit($id) {
        $this->requireAuth();
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        if ($order['user_id'] != Auth::id() && Auth::level() < 4) {
            http_response_code(403);
            View::render('errors/403');
            return;
        }
        
        if ($order['status'] !== 'pending') {
            Session::flash('error', '只能编辑待接单状态的订单');
            redirect('/orders/' . $id);
        }
        
        $videoTypes = $this->videoTypeModel->getActive();
        
        $this->view('orders/edit', [
            'order' => $order,
            'videoTypes' => $videoTypes
        ]);
    }
    
    public function update($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        if ($order['user_id'] != Auth::id() && Auth::level() < 4) {
            http_response_code(403);
            View::render('errors/403');
            return;
        }
        
        $errors = $this->validate($_POST, [
            'title' => 'required|min:3|max:200',
            'start_date' => 'required',
            'deadline' => 'required'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/orders/' . $id . '/edit');
        }
        
        $this->orderModel->update($id, [
            'title' => $_POST['title'],
            'description' => $_POST['description'] ?? '',
            'requirements' => $_POST['requirements'] ?? '',
            'start_date' => $_POST['start_date'],
            'deadline' => $_POST['deadline'],
            'suggested_deadline' => $_POST['suggested_deadline'] ?? null,
            'priority' => $_POST['priority'] ?? 'normal'
        ]);
        
        Session::flash('success', '订单更新成功');
        redirect('/orders/' . $id);
    }
    
    public function accept($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (Auth::level() < 3) {
            json_response(['success' => false, 'message' => '权限不足']);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['user_id'] == Auth::id()) {
            json_response(['success' => false, 'message' => '不能接自己发布的订单']);
            return;
        }
        
        if ($order['status'] !== 'pending') {
            json_response(['success' => false, 'message' => '订单已被接取或已取消']);
            return;
        }
        
        $result = $this->orderModel->acceptOrder($id, Auth::id());
        
        if (!$result) {
            json_response(['success' => false, 'message' => '接单失败']);
            return;
        }
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'order_accept', "接单 #{$id}");
        
        $mailer = new Mailer();
        $orderUser = $this->userModel->find($order['user_id']);
        if ($orderUser && !empty($orderUser['email'])) {
            $mailer->sendOrderStatusChanged($orderUser['email'], [
                'orderNo' => $order['order_no'],
                'oldStatus' => '待接单',
                'newStatus' => '已接单',
                'updatedAt' => date('Y-m-d H:i:s'),
                'note' => '剪辑师 ' . Auth::user()['username'] . ' 已接单，请尽快确认价格',
                'orderUrl' => url('/orders/' . $id)
            ]);
        }
        
        json_response(['success' => true, 'message' => '接单成功']);
    }
    
    public function submitQuote($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if (Auth::level() < 3 || $order['editor_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if ($order['status'] !== 'accepted') {
            json_response(['success' => false, 'message' => '订单状态不允许报价']);
            return;
        }
        
        $price = floatval($_POST['price'] ?? 0);
        if ($price <= 0) {
            json_response(['success' => false, 'message' => '请输入有效金额']);
            return;
        }
        
        $this->orderModel->submitQuote($id, $price);
        
        json_response(['success' => true, 'message' => '报价已提交']);
    }
    
    public function confirmPrice($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['user_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if ($order['status'] !== 'accepted') {
            json_response(['success' => false, 'message' => '订单状态不允许确认']);
            return;
        }
        
        $quotedPrice = floatval($order['quoted_price'] ?? $order['price']);
        $discount = 0;
        $couponId = null;
        
        if (!empty($_POST['coupon_code'])) {
            $coupon = $this->couponModel->findByCode($_POST['coupon_code']);
            if ($coupon && $this->couponModel->canUse($coupon['id'], Auth::id())) {
                if ($coupon['type'] === 'fixed') {
                    $discount = min($coupon['value'], $quotedPrice);
                } else {
                    $discount = min($quotedPrice * $coupon['value'] / 100, $coupon['max_discount'] ?? $quotedPrice);
                }
                $couponId = $coupon['id'];
            }
        }
        
        $finalPrice = $quotedPrice - $discount;
        
        $user = $this->userModel->find(Auth::id());
        if ($user['balance'] < $finalPrice) {
            json_response(['success' => false, 'message' => '余额不足，请先充值']);
            return;
        }
        
        $balanceBefore = $user['balance'];
        
        // 扣款操作 - 只执行一次
        $this->userModel->addInProgressBalance(Auth::id(), $finalPrice);
        
        $this->orderModel->confirmPrice($id, $finalPrice, $couponId, $discount);
        
        if ($couponId) {
            $this->couponModel->useCoupon($couponId, Auth::id(), $id);
        }
        
        $user = $this->userModel->find(Auth::id());
        
        $this->transactionModel->create([
            'user_id' => Auth::id(),
            'type' => 'expense',
            'amount' => $finalPrice,
            'description' => "订单 #{$order['order_no']} 支付",
            'order_id' => $id,
            'balance_before' => $balanceBefore,
            'balance_after' => $user['balance'],
            'status' => 'completed',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->orderModel->startProgress($id);
        
        $this->orderModel->update($id, [
            'in_progress_balance' => $finalPrice
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), "顾客确认价格 ¥{$finalPrice}，订单开始进行", 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'order_start', "确认订单价格 #{$id}，金额 ¥{$finalPrice}");
        
        $mailer = new Mailer();
        $editor = $this->userModel->find($order['editor_id']);
        if ($editor && !empty($editor['email'])) {
            $mailer->sendOrderStatusChanged($editor['email'], [
                'orderNo' => $order['order_no'],
                'oldStatus' => '已接单',
                'newStatus' => '进行中',
                'updatedAt' => date('Y-m-d H:i:s'),
                'note' => '顾客已确认价格，订单开始进行',
                'orderUrl' => url('/orders/' . $id)
            ]);
        }
        
        json_response(['success' => true, 'message' => '订单已开始进行']);
    }
    
    public function requestCompletion($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if (Auth::level() < 3 || $order['editor_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if (!in_array($order['status'], ['in_progress', 'revision'])) {
            json_response(['success' => false, 'message' => '订单状态不允许此操作']);
            return;
        }
        
        $deliveryUrl = $_POST['delivery_url'] ?? '';
        
        $this->orderModel->requestCompletion($id, $deliveryUrl);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '剪辑师已完成，等待顾客确认', 'delivery');
        
        json_response(['success' => true, 'message' => '已提交完成申请，等待顾客确认']);
    }
    
    public function confirmCompletion($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['user_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if ($order['status'] !== 'in_progress' || empty($order['completion_requested_at'])) {
            json_response(['success' => false, 'message' => '订单状态不允许确认']);
            return;
        }
        
        // 剪辑师应该获得原价，而不是折扣后的价格
        // 优惠券的折扣由平台承担
        $editorAmount = $order['quoted_price'] ?? $order['price'];
        $finalPrice = $order['final_price'] ?? $editorAmount;
        
        $this->orderModel->confirmCompletion($id);
        
        $editor = $this->userModel->find($order['editor_id']);
        $editorBalanceBefore = $editor['balance'] ?? 0;
        
        $serviceFeeRate = $this->getServiceFeeRate();
        $serviceFee = round($editorAmount * $serviceFeeRate / 100, 2);
        $editorNetIncome = $editorAmount - $serviceFee;
        
        $this->userModel->transferInProgressToEditor($order['user_id'], $order['editor_id'], $editorAmount, $id);
        
        $editor = $this->userModel->find($order['editor_id']);
        
        $this->transactionModel->create([
            'user_id' => $order['editor_id'],
            'order_id' => $id,
            'type' => 'income',
            'amount' => $editorNetIncome,
            'balance_before' => $editorBalanceBefore,
            'balance_after' => $editor['balance'],
            'description' => "订单 #{$order['order_no']} 完成收入" . ($serviceFee > 0 ? " (已扣除服务费¥{$serviceFee})" : ""),
            'status' => 'completed',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '顾客确认完成', 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'order_confirm', "确认订单完成 #{$id}");
        
        $mailer = new Mailer();
        $orderUser = $this->userModel->find($order['user_id']);
        $editor = $this->userModel->find($order['editor_id']);
        
        if ($orderUser && !empty($orderUser['email'])) {
            $mailer->sendOrderStatusChanged($orderUser['email'], [
                'orderNo' => $order['order_no'],
                'oldStatus' => '进行中',
                'newStatus' => '已完成',
                'updatedAt' => date('Y-m-d H:i:s'),
                'note' => '订单已完成，感谢您的使用',
                'orderUrl' => url('/orders/' . $id)
            ]);
        }
        
        if ($editor && !empty($editor['email'])) {
            $mailer->sendOrderStatusChanged($editor['email'], [
                'orderNo' => $order['order_no'],
                'oldStatus' => '进行中',
                'newStatus' => '已完成',
                'updatedAt' => date('Y-m-d H:i:s'),
                'note' => '订单已完成，收入已到账',
                'orderUrl' => url('/orders/' . $id)
            ]);
        }
        
        json_response(['success' => true, 'message' => '订单已完成']);
    }
    
    public function requestRevision($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['user_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if ($order['status'] !== 'in_progress' || empty($order['completion_requested_at'])) {
            json_response(['success' => false, 'message' => '订单状态不允许申请修改']);
            return;
        }
        
        $reason = trim($_POST['reason'] ?? '');
        if (empty($reason)) {
            json_response(['success' => false, 'message' => '请填写修改原因']);
            return;
        }
        
        $user = $this->userModel->find(Auth::id());
        $maxRevisions = ($user && $user['level'] == 2) ? 10 : 2;
        
        if ($order['revision_count'] >= $maxRevisions) {
            json_response(['success' => false, 'message' => "已达到最大修改次数({$maxRevisions}次)"]);
            return;
        }
        
        $this->orderModel->requestRevision($id, $reason);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), "申请修改({$order['revision_count']}/{$maxRevisions}): {$reason}", 'revision_request');
        
        $mailer = new Mailer();
        $editor = $this->userModel->find($order['editor_id']);
        if ($editor && !empty($editor['email'])) {
            $mailer->sendOrderStatusChanged($editor['email'], [
                'orderNo' => $order['order_no'],
                'oldStatus' => '进行中',
                'newStatus' => '整改中',
                'updatedAt' => date('Y-m-d H:i:s'),
                'note' => '顾客申请修改: ' . $reason,
                'orderUrl' => url('/orders/' . $id)
            ]);
        }
        
        json_response(['success' => true, 'message' => '修改申请已提交']);
    }
    
    public function cancel($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        $userId = Auth::id();
        $userLevel = Auth::level();
        
        if ($userLevel >= 4) {
            return $this->adminCancel($order);
        }
        
        if ($order['user_id'] == $userId) {
            return $this->clientCancel($order);
        }
        
        if ($order['editor_id'] == $userId && $userLevel >= 3) {
            return $this->editorCancel($order);
        }
        
        json_response(['success' => false, 'message' => '无权操作此订单']);
    }
    
    private function clientCancel($order) {
        $userId = Auth::id();
        
        if (in_array($order['status'], ['pending', 'accepted'])) {
            $reason = $_POST['reason'] ?? '';
            $this->orderModel->cancelByClient($order['id'], $reason);
            
            $logModel = new LogModel();
            $logModel->log($userId, 'order_cancel', "取消订单 #{$order['id']}");
            
            $mailer = new Mailer();
            if ($order['editor_id']) {
                $editor = $this->userModel->find($order['editor_id']);
                if ($editor && !empty($editor['email'])) {
                    $mailer->sendOrderStatusChanged($editor['email'], [
                        'orderNo' => $order['order_no'],
                        'oldStatus' => $order['status'] == 'pending' ? '待接单' : '已接单',
                        'newStatus' => '已取消',
                        'updatedAt' => date('Y-m-d H:i:s'),
                        'note' => '顾客取消了订单: ' . $reason,
                        'orderUrl' => url('/orders/' . $order['id'])
                    ]);
                }
            }
            
            json_response(['success' => true, 'message' => '订单已取消']);
            return;
        }
        
        if (in_array($order['status'], ['in_progress', 'revision'])) {
            if (!empty($order['cancel_request_at'])) {
                json_response(['success' => false, 'message' => '已有取消申请待处理']);
                return;
            }
            
            $reason = $_POST['reason'] ?? '';
            $hasDispute = !empty($_POST['has_dispute']);
            
            $this->orderModel->requestCancel($order['id'], $userId, $reason, $hasDispute);
            
            $logModel = new LogModel();
            $logModel->log($userId, 'cancel_request', "申请取消订单 #{$order['id']}" . ($hasDispute ? '(有异议)' : ''));
            
            if ($hasDispute) {
                json_response(['success' => true, 'message' => '取消申请已提交，异议已标记，等待管理员处理']);
            } else {
                json_response(['success' => true, 'message' => '取消申请已提交，等待剪辑师确认']);
            }
            return;
        }
        
        json_response(['success' => false, 'message' => '订单状态不允许取消']);
    }
    
    private function editorCancel($order) {
        $userId = Auth::id();
        
        if ($order['status'] === 'accepted') {
            $this->orderModel->update($order['id'], [
                'editor_id' => null,
                'status' => 'pending',
                'accepted_at' => null,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $logModel = new LogModel();
            $logModel->log($userId, 'order_release', "放弃订单 #{$order['id']}");
            
            $mailer = new Mailer();
            $orderUser = $this->userModel->find($order['user_id']);
            if ($orderUser && !empty($orderUser['email'])) {
                $mailer->sendOrderStatusChanged($orderUser['email'], [
                    'orderNo' => $order['order_no'],
                    'oldStatus' => '已接单',
                    'newStatus' => '待接单',
                    'updatedAt' => date('Y-m-d H:i:s'),
                    'note' => '剪辑师已放弃订单，订单重新变为待接单状态',
                    'orderUrl' => url('/orders/' . $order['id'])
                ]);
            }
            
            json_response(['success' => true, 'message' => '已放弃订单，订单重新变为待接单状态']);
            return;
        }
        
        if (in_array($order['status'], ['in_progress', 'revision'])) {
            if (!empty($order['cancel_request_at']) && $order['cancel_request_by'] != $userId) {
                $laborFee = $this->orderModel->calculateLaborFee($order);
                
                $this->orderModel->approveCancel($order['id']);
                
                $finalPrice = $order['final_price'] ?? $order['quoted_price'] ?? $order['price'];
                $refundAmount = $finalPrice - $laborFee;
                
                if ($laborFee > 0) {
                    $this->userModel->transferInProgressToEditor($order['user_id'], $userId, $laborFee, $order['id']);
                }
                
                if ($refundAmount > 0) {
                    $this->userModel->refundInProgressBalance($order['user_id'], $refundAmount);
                }
                
                $logModel = new LogModel();
                $logModel->log($userId, 'cancel_approve', "同意取消订单 #{$order['id']}，劳动费 ¥{$laborFee}");
                
                $mailer = new Mailer();
                $orderUser = $this->userModel->find($order['user_id']);
                if ($orderUser && !empty($orderUser['email'])) {
                    $mailer->sendOrderStatusChanged($orderUser['email'], [
                        'orderNo' => $order['order_no'],
                        'oldStatus' => $order['status'] == 'in_progress' ? '进行中' : '整改中',
                        'newStatus' => '已取消',
                        'updatedAt' => date('Y-m-d H:i:s'),
                        'note' => '订单已取消，劳动费 ¥' . $laborFee . '，退款 ¥' . $refundAmount,
                        'orderUrl' => url('/orders/' . $order['id'])
                    ]);
                }
                
                json_response(['success' => true, 'message' => '已同意取消，订单已取消']);
                return;
            }
            
            json_response(['success' => false, 'message' => '需要顾客先发起取消申请']);
            return;
        }
        
        json_response(['success' => false, 'message' => '订单状态不允许此操作']);
    }
    
    private function adminCancel($order) {
        $reason = $_POST['reason'] ?? '管理员强制取消';
        
        $this->orderModel->update($order['id'], [
            'status' => 'cancelled',
            'cancelled_at' => date('Y-m-d H:i:s'),
            'cancel_reason' => $reason,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        if (!empty($order['in_progress_balance']) && $order['in_progress_balance'] > 0) {
            $user = $this->userModel->find($order['user_id']);
            $balanceBefore = $user['balance'];
            $this->userModel->refundInProgressBalance($order['user_id'], $order['in_progress_balance']);
            $user = $this->userModel->find($order['user_id']);
            
            $this->transactionModel->create([
                'user_id' => $order['user_id'],
                'order_id' => $order['id'],
                'type' => 'refund',
                'amount' => $order['in_progress_balance'],
                'balance_before' => $balanceBefore,
                'balance_after' => $user['balance'],
                'description' => "管理员取消订单 #{$order['order_no']} 退款",
                'status' => 'completed',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'admin_cancel', "管理员取消订单 #{$order['id']}");
        
        $mailer = new Mailer();
        $orderUser = $this->userModel->find($order['user_id']);
        if ($orderUser && !empty($orderUser['email'])) {
            $mailer->sendOrderStatusChanged($orderUser['email'], [
                'orderNo' => $order['order_no'],
                'oldStatus' => $order['status'],
                'newStatus' => '已取消',
                'updatedAt' => date('Y-m-d H:i:s'),
                'note' => '管理员取消订单: ' . $reason,
                'orderUrl' => url('/orders/' . $order['id'])
            ]);
        }
        
        if ($order['editor_id']) {
            $editor = $this->userModel->find($order['editor_id']);
            if ($editor && !empty($editor['email'])) {
                $mailer->sendOrderStatusChanged($editor['email'], [
                    'orderNo' => $order['order_no'],
                    'oldStatus' => $order['status'],
                    'newStatus' => '已取消',
                    'updatedAt' => date('Y-m-d H:i:s'),
                    'note' => '管理员取消订单: ' . $reason,
                    'orderUrl' => url('/orders/' . $order['id'])
                ]);
            }
        }
        
        json_response(['success' => true, 'message' => '订单已取消']);
    }
    
    public function approveCancel($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        $userId = Auth::id();
        
        if ($order['editor_id'] != $userId && Auth::level() < 4) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if (empty($order['cancel_request_at'])) {
            json_response(['success' => false, 'message' => '没有待处理的取消申请']);
            return;
        }
        
        $laborFee = $this->orderModel->calculateLaborFee($order);
        
        $this->orderModel->approveCancel($id);
        
        $finalPrice = $order['final_price'] ?? $order['quoted_price'] ?? $order['price'];
        $refundAmount = $finalPrice - $laborFee;
        
        if ($laborFee > 0) {
            $editor = $this->userModel->find($userId);
            $editorBalanceBefore = $editor['balance'];
            $this->userModel->transferInProgressToEditor($order['user_id'], $userId, $laborFee, $id);
            $editor = $this->userModel->find($userId);
            
            $this->transactionModel->create([
                'user_id' => $userId,
                'order_id' => $id,
                'type' => 'labor_fee',
                'amount' => $laborFee,
                'balance_before' => $editorBalanceBefore,
                'balance_after' => $editor['balance'],
                'description' => "订单 #{$order['order_no']} 取消劳动费",
                'status' => 'completed',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        if ($refundAmount > 0) {
            $client = $this->userModel->find($order['user_id']);
            $clientBalanceBefore = $client['balance'];
            $this->userModel->refundInProgressBalance($order['user_id'], $refundAmount);
            $client = $this->userModel->find($order['user_id']);
            
            $this->transactionModel->create([
                'user_id' => $order['user_id'],
                'order_id' => $id,
                'type' => 'refund',
                'amount' => $refundAmount,
                'balance_before' => $clientBalanceBefore,
                'balance_after' => $client['balance'],
                'description' => "订单 #{$order['order_no']} 取消退款",
                'status' => 'completed',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $logModel = new LogModel();
        $logModel->log($userId, 'cancel_approve', "同意取消订单 #{$id}，劳动费 ¥{$laborFee}");
        
        json_response(['success' => true, 'message' => '已同意取消，订单已取消']);
    }
    
    public function rejectCancel($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['editor_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if (empty($order['cancel_request_at'])) {
            json_response(['success' => false, 'message' => '没有待处理的取消申请']);
            return;
        }
        
        $this->orderModel->rejectCancel($id);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'cancel_reject', "拒绝取消申请 #{$id}");
        
        json_response(['success' => true, 'message' => '已拒绝取消申请']);
    }
    
    public function comment($id) {
        $this->requireAuth();
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            Session::flash('error', '订单不存在');
            redirect('/orders');
            return;
        }
        
        $this->checkOrderAccess($order);
        
        $content = trim($_POST['content'] ?? '');
        
        if (empty($content)) {
            Session::flash('error', '评论内容不能为空');
            redirect('/orders/' . $id);
            return;
        }
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), $content, 'comment');
        
        $mailer = new Mailer();
        if (Auth::id() == $order['user_id'] && $order['editor_id']) {
            $editor = $this->userModel->find($order['editor_id']);
            if ($editor && !empty($editor['email'])) {
                $mailer->sendOrderStatusChanged($editor['email'], [
                    'orderNo' => $order['order_no'],
                    'oldStatus' => '订单对话',
                    'newStatus' => '订单对话',
                    'updatedAt' => date('Y-m-d H:i:s'),
                    'note' => '顾客发送了新消息: ' . $content,
                    'orderUrl' => url('/orders/' . $id)
                ]);
            }
        } elseif (Auth::id() == $order['editor_id']) {
            $orderUser = $this->userModel->find($order['user_id']);
            if ($orderUser && !empty($orderUser['email'])) {
                $mailer->sendOrderStatusChanged($orderUser['email'], [
                    'orderNo' => $order['order_no'],
                    'oldStatus' => '订单对话',
                    'newStatus' => '订单对话',
                    'updatedAt' => date('Y-m-d H:i:s'),
                    'note' => '剪辑师发送了新消息: ' . $content,
                    'orderUrl' => url('/orders/' . $id)
                ]);
            }
        }
        
        Session::flash('success', '评论已发送');
        redirect('/orders/' . $id);
    }
    
    public function calendar() {
        $this->requireAuth();
        
        $userId = Auth::id();
        $level = Auth::level();
        
        $orders = $this->orderModel->getCalendarEvents($userId, $level);
        
        $calendarOrders = [];
        foreach ($orders as $order) {
            $calendarOrders[] = [
                'id' => $order['id'],
                'title' => $order['title'],
                'status' => $order['status'],
                'start_date' => $order['start_date'],
                'deadline' => $order['deadline']
            ];
        }
        
        $upcomingOrders = $this->orderModel->getUpcomingOrders($userId, $level, 10);
        
        $this->view('orders/calendar', [
            'orders' => json_encode($calendarOrders),
            'upcomingOrders' => $upcomingOrders
        ]);
    }
    
    public function apiList() {
        $this->requireAuth();
        
        $userId = Auth::id();
        $level = Auth::level();
        
        $events = $this->orderModel->getCalendarEvents($userId, $level);
        
        $calendarEvents = [];
        foreach ($events as $event) {
            $calendarEvents[] = [
                'id' => $event['id'],
                'title' => $event['title'],
                'start' => $event['start_date'],
                'end' => date('Y-m-d', strtotime($event['deadline'] . ' +1 day')),
                'status' => $event['status'],
                'url' => '/orders/' . $event['id']
            ];
        }
        
        json_response($calendarEvents);
    }
    
    private function checkOrderAccess($order) {
        $level = Auth::level();
        $userId = Auth::id();
        
        if ($level >= 4) {
            return true;
        }
        
        if ($level == 3) {
            if ($order['editor_id'] == $userId || ($order['status'] === 'pending' && $order['user_id'] != $userId)) {
                return true;
            }
        } else {
            if ($order['user_id'] == $userId) {
                return true;
            }
        }
        
        http_response_code(403);
        View::render('errors/403');
        exit;
    }
    
    public function requestChange($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['user_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if ($order['status'] !== 'accepted') {
            json_response(['success' => false, 'message' => '订单状态不允许换人']);
            return;
        }
        
        if ($order['change_request'] !== 'none') {
            json_response(['success' => false, 'message' => '已有待处理的变更请求']);
            return;
        }
        
        $this->orderModel->update($id, [
            'change_request' => 'client_change',
            'change_request_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '客户申请更换剪辑师', 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'change_request', "申请更换剪辑师 #{$id}");
        
        json_response(['success' => true, 'message' => '已提交换人申请，等待剪辑师同意']);
    }
    
    public function requestAbandon($id) {
        $this->requireAuth();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['editor_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        if ($order['status'] !== 'accepted') {
            json_response(['success' => false, 'message' => '订单状态不允许放弃']);
            return;
        }
        
        if ($order['change_request'] !== 'none') {
            json_response(['success' => false, 'message' => '已有待处理的变更请求']);
            return;
        }
        
        $this->orderModel->update($id, [
            'change_request' => 'editor_abandon',
            'change_request_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '剪辑师申请放弃订单', 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'abandon_request', "申请放弃订单 #{$id}");
        
        json_response(['success' => true, 'message' => '已提交放弃申请，等待客户同意']);
    }
    
    public function approveChange($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['change_request'] !== 'client_change') {
            json_response(['success' => false, 'message' => '没有待处理的换人申请']);
            return;
        }
        
        if ($order['editor_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        $this->orderModel->update($id, [
            'status' => 'pending',
            'editor_id' => null,
            'accepted_at' => null,
            'change_request' => 'none',
            'change_request_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '剪辑师同意换人，订单已变为待接单状态', 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'change_approve', "同意换人 #{$id}");
        
        json_response(['success' => true, 'message' => '已同意换人，订单已变为待接单状态']);
    }
    
    public function rejectChange($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['change_request'] !== 'client_change') {
            json_response(['success' => false, 'message' => '没有待处理的换人申请']);
            return;
        }
        
        if ($order['editor_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        $this->orderModel->update($id, [
            'change_request' => 'none',
            'change_request_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '剪辑师拒绝换人申请', 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'change_reject', "拒绝换人 #{$id}");
        
        json_response(['success' => true, 'message' => '已拒绝换人申请']);
    }
    
    public function approveAbandon($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['change_request'] !== 'editor_abandon') {
            json_response(['success' => false, 'message' => '没有待处理的放弃申请']);
            return;
        }
        
        if ($order['user_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        $this->orderModel->update($id, [
            'status' => 'pending',
            'editor_id' => null,
            'accepted_at' => null,
            'change_request' => 'none',
            'change_request_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '客户同意剪辑师放弃，订单已变为待接单状态', 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'abandon_approve', "同意剪辑师放弃 #{$id}");
        
        json_response(['success' => true, 'message' => '已同意，订单已变为待接单状态']);
    }
    
    public function rejectAbandon($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $order = $this->orderModel->find($id);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($order['change_request'] !== 'editor_abandon') {
            json_response(['success' => false, 'message' => '没有待处理的放弃申请']);
            return;
        }
        
        if ($order['user_id'] != Auth::id()) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        $this->orderModel->update($id, [
            'change_request' => 'none',
            'change_request_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $commentModel = new OrderCommentModel();
        $commentModel->addComment($id, Auth::id(), '客户拒绝剪辑师放弃申请', 'status_change');
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'abandon_reject', "拒绝剪辑师放弃 #{$id}");
        
        json_response(['success' => true, 'message' => '已拒绝放弃申请']);
    }
    
    private function getServiceFeeRate() {
        $db = Database::getInstance();
        $prefix = DB_PREFIX;
        $config = $db->fetch("SELECT config_value FROM {$prefix}system_configs WHERE config_key = 'service_fee_rate'");
        return $config ? floatval($config['config_value']) : 0;
    }
}
