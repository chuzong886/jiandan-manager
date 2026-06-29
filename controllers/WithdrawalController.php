<?php
class WithdrawalController extends Controller {
    private $withdrawalModel;
    
    public function __construct() {
        $this->withdrawalModel = new WithdrawalModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $status = $_GET['status'] ?? '';
        $withdrawals = $this->withdrawalModel->getAllWithdrawals($status);
        
        $this->view('admin/withdrawals/index', [
            'withdrawals' => $withdrawals,
            'status' => $status
        ]);
    }
    
    public function approve($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(['success' => false, 'message' => '无效请求']);
            return;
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
        
        $result = $this->withdrawalModel->approve($id, Auth::id());
        
        if ($result) {
            $logModel = new LogModel();
            $logModel->log(Auth::id(), 'withdrawal_approve', "批准提现申请 #{$id}，金额 {$withdrawal['amount']} 元");
            
            json_response(['success' => true, 'message' => '已批准提现申请']);
        } else {
            json_response(['success' => false, 'message' => '操作失败']);
        }
    }
    
    public function reject($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(['success' => false, 'message' => '无效请求']);
            return;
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
        
        $reason = $_POST['reason'] ?? '';
        
        $result = $this->withdrawalModel->reject($id, Auth::id(), $reason);
        
        if ($result) {
            $logModel = new LogModel();
            $logModel->log(Auth::id(), 'withdrawal_reject', "拒绝提现申请 #{$id}，金额 {$withdrawal['amount']} 元");
            
            json_response(['success' => true, 'message' => '已拒绝提现申请，金额已退回用户账户']);
        } else {
            json_response(['success' => false, 'message' => '操作失败']);
        }
    }
}
