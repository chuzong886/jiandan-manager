<?php
class WalletController extends Controller {
    private $userModel;
    private $transactionModel;
    private $withdrawalModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->transactionModel = new TransactionModel();
        $this->withdrawalModel = new WithdrawalModel();
    }
    
    public function index() {
        $this->requireAuth();
        
        $userId = Auth::id();
        $user = $this->userModel->find($userId);
        $transactions = $this->transactionModel->getUserTransactions($userId, 20);
        $pendingWithdrawals = $this->withdrawalModel->getUserPendingWithdrawals($userId);
        
        $this->view('wallet/index', [
            'user' => $user,
            'transactions' => $transactions,
            'pendingWithdrawals' => $pendingWithdrawals
        ]);
    }
    
    public function recharge() {
        $this->requireAuth();
        $this->validateCsrf();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/wallet');
        }
        
        $amount = floatval($_POST['amount'] ?? 0);
        $remark = trim($_POST['remark'] ?? '');
        
        if ($amount <= 0) {
            Session::flash('error', '充值金额必须大于0');
            redirect('/wallet');
        }
        
        if ($amount > 100000) {
            Session::flash('error', '单次充值金额不能超过100,000元');
            redirect('/wallet');
        }
        
        $userId = Auth::id();
        
        $this->transactionModel->create([
            'user_id' => $userId,
            'type' => 'recharge',
            'amount' => $amount,
            'balance_before' => 0,
            'balance_after' => 0,
            'description' => '人工充值申请' . ($remark ? ' - ' . $remark : ''),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log($userId, 'wallet_recharge', "申请人工充值 {$amount} 元");
        
        Session::flash('success', "充值申请已提交，金额 {$amount} 元，等待管理员审核");
        redirect('/wallet');
    }
    
    public function withdraw() {
        $this->requireAuth();
        $this->validateCsrf();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/wallet');
        }
        
        $amount = floatval($_POST['amount'] ?? 0);
        $withdrawMethod = $_POST['withdraw_method'] ?? 'bank';
        
        if ($amount <= 0) {
            Session::flash('error', '提现金额必须大于0');
            redirect('/wallet');
        }
        
        $userId = Auth::id();
        $user = $this->userModel->find($userId);
        
        if ($user['balance'] < $amount) {
            Session::flash('error', '余额不足');
            redirect('/wallet');
        }
        
        $balanceBefore = $user['balance'];
        $balanceAfter = $balanceBefore - $amount;
        $pendingBalance = ($user['pending_balance'] ?? 0) + $amount;
        
        $this->userModel->update($userId, [
            'balance' => $balanceAfter,
            'pending_balance' => $pendingBalance
        ]);
        
        $withdrawalData = [
            'user_id' => $userId,
            'amount' => $amount,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if ($withdrawMethod === 'alipay') {
            $withdrawalData['alipay_account'] = $_POST['alipay_account'] ?? '';
        } elseif ($withdrawMethod === 'wechat') {
            $withdrawalData['wechat_account'] = $_POST['wechat_account'] ?? '';
        } else {
            $withdrawalData['bank_name'] = $_POST['bank_name'] ?? '';
            $withdrawalData['bank_account'] = $_POST['bank_account'] ?? '';
            $withdrawalData['bank_holder'] = $_POST['bank_holder'] ?? '';
        }
        
        $withdrawalId = $this->withdrawalModel->create($withdrawalData);
        
        $this->transactionModel->create([
            'user_id' => $userId,
            'type' => 'withdraw',
            'amount' => -$amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => '提现申请 #' . $withdrawalId,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log($userId, 'wallet_withdraw', "申请提现 {$amount} 元");
        
        Session::flash('success', "提现申请已提交，金额 {$amount} 元，等待审核");
        redirect('/wallet');
    }
    
    public function loadMoreTransactions() {
        $this->requireAuth();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $offset = intval($_GET['offset'] ?? 0);
        $limit = 20;
        
        $userId = Auth::id();
        $transactions = $this->transactionModel->getUserTransactions($userId, $limit, $offset);
        
        $html = '';
        foreach ($transactions as $tx) {
            $typeLabels = [
                'recharge' => ['label' => '充值', 'class' => 'success'],
                'income' => ['label' => '收入', 'class' => 'primary'],
                'expense' => ['label' => '支出', 'class' => 'danger'],
                'withdraw' => ['label' => '提现', 'class' => 'warning'],
                'refund' => ['label' => '退款', 'class' => 'info'],
                'labor_fee' => ['label' => '劳动费', 'class' => 'secondary']
            ];
            $typeInfo = $typeLabels[$tx['type']] ?? ['label' => $tx['type'], 'class' => 'secondary'];
            $isIncome = in_array($tx['type'], ['recharge', 'income', 'refund', 'labor_fee']);
            
            $html .= '<tr>';
            $html .= '<td>' . format_date($tx['created_at']) . '</td>';
            $html .= '<td><span class="badge bg-' . $typeInfo['class'] . '">' . $typeInfo['label'] . '</span>';
            if ($tx['status'] === 'pending') {
                $html .= ' <span class="badge bg-secondary">待审核</span>';
            }
            $html .= '</td>';
            $html .= '<td class="' . ($isIncome ? 'text-success' : 'text-danger') . '">';
            $html .= ($isIncome ? '+' : '-') . format_money($tx['amount']);
            $html .= '</td>';
            $html .= '<td>' . format_money($tx['balance_after'] ?? 0) . '</td>';
            $html .= '<td>' . escape($tx['description'] ?? '-') . '</td>';
            $html .= '</tr>';
        }
        
        json_response([
            'success' => true,
            'html' => $html,
            'has_more' => count($transactions) === $limit
        ]);
    }
}
