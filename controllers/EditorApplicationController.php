<?php
class EditorApplicationController extends Controller {
    private $applicationModel;
    private $userModel;
    
    public function __construct() {
        $this->applicationModel = new EditorApplicationModel();
        $this->userModel = new UserModel();
    }
    
    public function apply() {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $userId = Auth::id();
        $user = Auth::user();
        
        if ($user['level'] >= 3) {
            json_response(['success' => false, 'message' => '您已经是剪辑师或更高级别用户']);
            return;
        }
        
        if ($this->applicationModel->hasPendingApplication($userId)) {
            json_response(['success' => false, 'message' => '您已有待审核的申请，请耐心等待']);
            return;
        }
        
        $errors = $this->validate($_POST, [
            'name' => 'required|min:2|max:100',
            'phone' => 'required|regex:/^1[3-9]\d{9}$/',
            'address' => 'required|min:5|max:255',
            'introduction' => 'required',
            'portfolio_url' => 'required'
        ]);
        
        if (!empty($errors)) {
            json_response(['success' => false, 'message' => '请检查表单数据', 'errors' => $errors]);
            return;
        }
        
        $this->applicationModel->createApplication([
            'user_id' => $userId,
            'name' => $_POST['name'],
            'phone' => $_POST['phone'],
            'address' => $_POST['address'],
            'introduction' => $_POST['introduction'],
            'portfolio_url' => $_POST['portfolio_url']
        ]);
        
        $logModel = new LogModel();
        $logModel->log($userId, 'editor_apply', "提交剪辑师申请");
        
        json_response(['success' => true, 'message' => '申请已提交，请等待审核']);
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireAdmin();
        
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $applications = $this->applicationModel->getAllApplications($perPage, ($page - 1) * $perPage, $status);
        $total = $this->applicationModel->countAll($status);
        $lastPage = ceil($total / $perPage);
        
        $pendingCount = $this->applicationModel->countPending();
        
        $this->view('admin/editor-applications/index', [
            'applications' => $applications,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'status' => $status,
            'pendingCount' => $pendingCount
        ]);
    }
    
    public function show($id) {
        $this->requireAuth();
        $this->requireAdmin();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $application = $this->applicationModel->find($id);
        
        if (!$application) {
            json_response(['success' => false, 'message' => '申请不存在']);
            return;
        }
        
        $user = $this->userModel->find($application['user_id']);
        $application['username'] = $user['username'] ?? '';
        $application['email'] = $user['email'] ?? '';
        
        json_response(['success' => true, 'data' => $application]);
    }
    
    public function approve($id) {
        $this->requireAuth();
        $this->requireAdmin();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $application = $this->applicationModel->find($id);
        
        if (!$application) {
            json_response(['success' => false, 'message' => '申请不存在']);
            return;
        }
        
        if ($application['status'] !== 'pending') {
            json_response(['success' => false, 'message' => '该申请已处理']);
            return;
        }
        
        $user = $this->userModel->find($application['user_id']);
        if (!$user) {
            json_response(['success' => false, 'message' => '用户不存在']);
            return;
        }
        
        $this->applicationModel->approve($id, Auth::id());
        
        $this->userModel->update($application['user_id'], ['level' => 3]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'editor_approve', "批准剪辑师申请: #{$id}");
        
        json_response(['success' => true, 'message' => '申请已批准，用户已升级为剪辑师']);
    }
    
    public function reject($id) {
        $this->requireAuth();
        $this->requireAdmin();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            exit;
        }
        
        $application = $this->applicationModel->find($id);
        
        if (!$application) {
            json_response(['success' => false, 'message' => '申请不存在']);
            return;
        }
        
        if ($application['status'] !== 'pending') {
            json_response(['success' => false, 'message' => '该申请已处理']);
            return;
        }
        
        $reason = $_POST['reason'] ?? '';
        
        $this->applicationModel->reject($id, Auth::id(), $reason);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'editor_reject', "拒绝剪辑师申请: #{$id}");
        
        json_response(['success' => true, 'message' => '申请已拒绝']);
    }
}
