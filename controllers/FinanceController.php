<?php
class FinanceController extends Controller {
    private $transactionModel;
    private $withdrawalModel;
    private $userModel;
    
    public function __construct() {
        $this->transactionModel = new TransactionModel();
        $this->withdrawalModel = new WithdrawalModel();
        $this->userModel = new UserModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireFinanceOrAdmin();
        
        $stats = $this->transactionModel->getStatistics();
        $withdrawalStats = $this->withdrawalModel->getStatistics();
        $serviceFeeStats = $this->getServiceFeeStats();
        $serviceFeeRate = $this->getServiceFeeRate();
        
        $year = (int)($_GET['year'] ?? date('Y'));
        $month = (int)($_GET['month'] ?? date('n'));
        
        $monthlyStats = $this->transactionModel->getMonthlyStatistics($year, $month);
        
        $pendingWithdrawals = $this->withdrawalModel->getPendingWithdrawals(10);
        
        $pendingRecharges = $this->transactionModel->where("type = 'recharge' AND status = 'pending'", [], 'created_at DESC', 10);
        
        $recentTransactions = $this->transactionModel->getRecentTransactions(10);
        
        $orderModel = new OrderModel();
        $disputedOrders = $orderModel->getDisputedOrders();
        
        $stats['total_expense'] = $withdrawalStats['approved_amount'];
        
        $this->view('admin/finance/index', [
            'stats' => $stats,
            'withdrawalStats' => $withdrawalStats,
            'serviceFeeStats' => $serviceFeeStats,
            'serviceFeeRate' => $serviceFeeRate,
            'monthlyStats' => $monthlyStats,
            'pendingWithdrawals' => $pendingWithdrawals,
            'pendingRecharges' => $pendingRecharges,
            'recentTransactions' => $recentTransactions,
            'disputedOrders' => $disputedOrders,
            'year' => $year,
            'month' => $month
        ]);
    }
    
    public function transactions() {
        $this->requireAuth();
        $this->requireFinanceOrAdmin();
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $type = $_GET['type'] ?? '';
        $userId = (int)($_GET['user_id'] ?? 0);
        
        $transactions = $this->transactionModel->getPaginated($page, $perPage, $type, $userId);
        $total = $this->transactionModel->countFiltered($type, $userId);
        $lastPage = ceil($total / $perPage);
        
        $this->view('admin/finance/transactions', [
            'transactions' => $transactions,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'type' => $type,
            'userId' => $userId
        ]);
    }
    
    public function withdrawals() {
        $this->requireAuth();
        $this->requireFinanceOrAdmin();
        
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $withdrawals = $this->withdrawalModel->getPaginated($page, $perPage, $status);
        $total = $this->withdrawalModel->countFiltered($status);
        $lastPage = ceil($total / $perPage);
        
        $this->view('admin/finance/withdrawals', [
            'withdrawals' => $withdrawals,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'status' => $status
        ]);
    }
    
    public function approveWithdrawal($id) {
        $this->requireAuth();
        $this->requireFinanceOrAdmin();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $withdrawal = $this->withdrawalModel->find($id);
        
        if (!$withdrawal) {
            json_response(['success' => false, 'message' => '提现申请不存在']);
            return;
        }
        
        if ($withdrawal['status'] !== 'pending') {
            json_response(['success' => false, 'message' => '该申请已处理']);
            return;
        }
        
        $action = $_POST['action'] ?? '';
        
        if ($action === 'approve') {
            $result = $this->withdrawalModel->approve($id, Auth::id());
            
            if ($result) {
                $logModel = new LogModel();
                $logModel->log(Auth::id(), 'withdrawal_approve', "批准提现申请: #{$id}");
                
                $user = $this->userModel->find($withdrawal['user_id']);
                if ($user && !empty($user['email'])) {
                    $mailer = new Mailer();
                    $mailer->sendWithdrawalSuccess($user['email'], [
                        'amount' => $withdrawal['amount'],
                        'fee' => $withdrawal['fee'],
                        'actualAmount' => $withdrawal['amount'] - $withdrawal['fee'],
                        'completedAt' => date('Y-m-d H:i:s'),
                        'balance' => $user['balance'],
                        'walletUrl' => url('/wallet')
                    ]);
                }
                
                json_response(['success' => true, 'message' => '提现申请已批准']);
            } else {
                json_response(['success' => false, 'message' => '批准失败']);
            }
        } elseif ($action === 'reject') {
            $reason = $_POST['reason'] ?? '';
            
            $result = $this->withdrawalModel->reject($id, Auth::id(), $reason);
            
            if ($result) {
                $logModel = new LogModel();
                $logModel->log(Auth::id(), 'withdrawal_reject', "拒绝提现申请: #{$id}");
                json_response(['success' => true, 'message' => '提现申请已拒绝']);
            } else {
                json_response(['success' => false, 'message' => '拒绝失败']);
            }
        }
        
        json_response(['success' => false, 'message' => '无效的操作']);
    }
    
    public function resolveDispute($orderId) {
        $this->requireAuth();
        $this->requireFinanceOrAdmin();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);
        
        if (!$order) {
            json_response(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if (!$order['has_dispute'] || $order['dispute_resolved']) {
            json_response(['success' => false, 'message' => '该订单没有未解决的异议']);
            return;
        }
        
        $resolution = $_POST['resolution'] ?? '';
        $resolutionType = $_POST['resolution_type'] ?? 'full_editor';
        
        $finalPrice = $order['final_price'] ?? $order['quoted_price'] ?? $order['price'];
        
        $userModel = new UserModel();
        
        if ($resolutionType === 'full_editor') {
            if ($order['editor_id']) {
                $userModel->transferInProgressToEditor($order['user_id'], $order['editor_id'], $finalPrice);
            }
            $resolutionText = '全额支付给剪辑师';
        } elseif ($resolutionType === 'full_client') {
            $userModel->refundInProgressBalance($order['user_id'], $finalPrice);
            $resolutionText = '全额退还给顾客';
        } else {
            $editorAmount = floatval($_POST['editor_amount'] ?? 0);
            $clientAmount = floatval($_POST['client_amount'] ?? 0);
            
            if (abs($editorAmount + $clientAmount - $finalPrice) > 0.01) {
                json_response(['success' => false, 'message' => '金额分配不正确']);
                return;
            }
            
            if ($editorAmount > 0 && $order['editor_id']) {
                $userModel->transferInProgressToEditor($order['user_id'], $order['editor_id'], $editorAmount);
            }
            if ($clientAmount > 0) {
                $userModel->refundInProgressBalance($order['user_id'], $clientAmount);
            }
            $resolutionText = "部分退款: 剪辑师¥{$editorAmount}, 顾客¥{$clientAmount}";
        }
        
        $orderModel->update($orderId, [
            'status' => 'cancelled',
            'cancelled_at' => date('Y-m-d H:i:s'),
            'cancel_reason' => '异议已处理: ' . $resolution,
            'dispute_resolved' => 1,
            'dispute_resolution' => $resolutionText
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'dispute_resolve', "处理订单 #{$orderId} 异议: {$resolutionText}");
        
        json_response(['success' => true, 'message' => '异议已处理']);
    }
    
    public function approveRecharge($id) {
        $this->requireAuth();
        $this->requireFinanceOrAdmin();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $transaction = $this->transactionModel->find($id);
        
        if (!$transaction) {
            json_response(['success' => false, 'message' => '充值申请不存在']);
            return;
        }
        
        if ($transaction['type'] !== 'recharge' || $transaction['status'] !== 'pending') {
            json_response(['success' => false, 'message' => '该申请已处理或类型错误']);
            return;
        }
        
        $action = $_POST['action'] ?? '';
        
        if ($action === 'approve') {
            $user = $this->userModel->find($transaction['user_id']);
            if (!$user) {
                json_response(['success' => false, 'message' => '用户不存在']);
                return;
            }
            
            $oldBalance = $user['balance'];
            $newBalance = $oldBalance + $transaction['amount'];
            
            $this->userModel->update($transaction['user_id'], ['balance' => $newBalance]);
            
            $this->transactionModel->update($id, [
                'status' => 'completed',
                'balance_before' => $oldBalance,
                'balance_after' => $newBalance
            ]);
            
            $logModel = new LogModel();
            $logModel->log(Auth::id(), 'recharge_approve', "批准充值申请: #{$id}, 金额: {$transaction['amount']}");
            
            $mailer = new Mailer();
            if ($user && !empty($user['email'])) {
                $mailer->sendRechargeSuccess($user['email'], [
                    'amount' => $transaction['amount'],
                    'rechargeTime' => date('Y-m-d H:i:s'),
                    'balance' => $newBalance,
                    'walletUrl' => url('/wallet')
                ]);
            }
            
            json_response(['success' => true, 'message' => '充值申请已批准']);
        } elseif ($action === 'reject') {
            $reason = $_POST['reason'] ?? '';
            
            $this->transactionModel->update($id, [
                'status' => 'rejected',
                'description' => $transaction['description'] . ' (拒绝原因: ' . $reason . ')'
            ]);
            
            $logModel = new LogModel();
            $logModel->log(Auth::id(), 'recharge_reject', "拒绝充值申请: #{$id}");
            
            json_response(['success' => true, 'message' => '充值申请已拒绝']);
        }
        
        json_response(['success' => false, 'message' => '无效的操作']);
    }
    
    private function getServiceFeeStats() {
        $db = Database::getInstance();
        $prefix = DB_PREFIX;
        
        $totalServiceFee = $db->fetch("SELECT COALESCE(SUM(service_fee), 0) as total FROM {$prefix}orders WHERE service_fee > 0");
        $totalOrders = $db->fetch("SELECT COUNT(*) as count FROM {$prefix}orders WHERE service_fee > 0");
        
        return [
            'total_service_fee' => $totalServiceFee['total'] ?? 0,
            'total_orders' => $totalOrders['count'] ?? 0
        ];
    }
    
    private function getServiceFeeRate() {
        $db = Database::getInstance();
        $prefix = DB_PREFIX;
        
        $config = $db->fetch("SELECT config_value FROM {$prefix}system_configs WHERE config_key = 'service_fee_rate'");
        
        return $config ? floatval($config['config_value']) : 0;
    }
    
    public function updateServiceFee() {
        $this->requireAuth();
        $this->requireFinanceOrAdmin();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $rate = floatval($_POST['service_fee_rate'] ?? 0);
        
        if ($rate < 0 || $rate > 100) {
            json_response(['success' => false, 'message' => '服务费率必须在0-100之间']);
            return;
        }
        
        $db = Database::getInstance();
        $prefix = DB_PREFIX;
        
        $existing = $db->fetch("SELECT id FROM {$prefix}system_configs WHERE config_key = 'service_fee_rate'");
        
        if ($existing) {
            $db->query("UPDATE {$prefix}system_configs SET config_value = ?, updated_at = NOW() WHERE config_key = 'service_fee_rate'", [$rate]);
        } else {
            $db->query("INSERT INTO {$prefix}system_configs (config_key, config_value, config_type, config_label, config_description, is_public, created_at) VALUES ('service_fee_rate', ?, 'number', '服务费率', '剪辑师完成订单后扣除的服务费比例（0-100之间的数字，表示百分比）', 0, NOW())", [$rate]);
        }
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'service_fee_update', "更新服务费率为: {$rate}%");
        
        json_response(['success' => true, 'message' => '服务费设置已保存']);
    }
}
