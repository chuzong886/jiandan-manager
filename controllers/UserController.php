<?php
class UserController extends Controller {
    private $userModel;
    private $transactionModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->transactionModel = new TransactionModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireAdmin();
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $username = trim($_GET['username'] ?? '');
        $level = isset($_GET['level']) ? intval($_GET['level']) : 0;
        
        $conditions = [];
        $params = [];
        
        if ($username) {
            $conditions[] = 'u.username LIKE ?';
            $params[] = '%' . $username . '%';
        }
        
        if ($level) {
            $conditions[] = 'u.level = ?';
            $params[] = $level;
        }
        
        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        
        $sql = "SELECT u.* FROM {prefix}users u {$whereClause} ORDER BY u.id DESC LIMIT " . (($page - 1) * $perPage) . ", {$perPage}";
        
        $users = $this->userModel->db->fetchAll($sql, $params);
        
        $countSql = "SELECT COUNT(*) as total FROM {prefix}users u {$whereClause}";
        $totalResult = $this->userModel->db->fetch($countSql, $params);
        $total = $totalResult['total'] ?? 0;
        $lastPage = ceil($total / $perPage);
        
        $this->view('admin/users/index', [
            'users' => $users,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total
        ]);
    }
    
    public function updateBalance() {
        $this->requireAuth();
        $this->requireAdmin();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $userId = intval($_POST['user_id'] ?? 0);
        $operationType = $_POST['operation_type'] ?? '';
        $amount = floatval($_POST['amount'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');
        
        if (!$userId) {
            json_response(['success' => false, 'message' => '用户ID不能为空']);
            return;
        }
        
        if (!in_array($operationType, ['add', 'subtract'])) {
            json_response(['success' => false, 'message' => '操作类型无效']);
            return;
        }
        
        if ($amount <= 0) {
            json_response(['success' => false, 'message' => '金额必须大于0']);
            return;
        }
        
        if (empty($reason)) {
            json_response(['success' => false, 'message' => '备注不能为空']);
            return;
        }
        
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            json_response(['success' => false, 'message' => '用户不存在']);
            return;
        }
        
        $oldBalance = $user['balance'];
        
        if ($operationType === 'subtract' && $oldBalance < $amount) {
            json_response(['success' => false, 'message' => '用户余额不足']);
            return;
        }
        
        $newBalance = $operationType === 'add' 
            ? $oldBalance + $amount 
            : $oldBalance - $amount;
        
        $this->userModel->update($userId, ['balance' => $newBalance]);
        
        $transactionType = $operationType === 'add' ? 'income' : 'expense';
        
        $this->transactionModel->create([
            'user_id' => $userId,
            'type' => $transactionType,
            'amount' => $amount,
            'balance_before' => $oldBalance,
            'balance_after' => $newBalance,
            'description' => '管理员手动' . ($operationType === 'add' ? '增加' : '减少') . '余额: ' . $reason,
            'status' => 'completed',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'balance_update', "修改用户 #{$userId} 余额: {$operationType} ¥{$amount}, 原因: {$reason}");
        
        json_response(['success' => true, 'message' => '余额修改成功']);
    }
}