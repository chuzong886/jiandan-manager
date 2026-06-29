<?php
class MemberController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $level = $_GET['level'] ?? '';
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $conditions = '1=1';
        $params = [];
        
        if ($level) {
            $conditions .= ' AND level = ?';
            $params[] = $level;
        }
        
        if ($status) {
            $conditions .= ' AND status = ?';
            $params[] = $status;
        }
        
        if ($search) {
            $conditions .= ' AND (username LIKE ? OR email LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        $result = $this->userModel->paginate($page, $perPage, $conditions, $params, 'created_at DESC');
        
        $this->view('admin/members/index', [
            'members' => $result['data'],
            'page' => $result['page'],
            'lastPage' => $result['last_page'],
            'total' => $result['total'],
            'level' => $level,
            'status' => $status,
            'search' => $search
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $this->view('admin/members/create');
    }
    
    public function store() {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'level' => 'required|numeric'
        ]);
        
        if ($this->userModel->findByUsername($_POST['username'])) {
            $errors['username'] = '用户名已存在';
        }
        
        if ($this->userModel->findByEmail($_POST['email'])) {
            $errors['email'] = '邮箱已被注册';
        }
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/admin/members/create');
        }
        
        $this->userModel->create([
            'username' => $_POST['username'],
            'password' => Auth::hashPassword($_POST['password']),
            'email' => $_POST['email'],
            'level' => $_POST['level'],
            'status' => $_POST['status'] ?? 'active',
            'phone' => $_POST['phone'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'member_create', "创建用户: {$_POST['username']}");
        
        Session::flash('success', '用户创建成功');
        redirect('/admin/members');
    }
    
    public function edit($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $member = $this->userModel->find($id);
        
        if (!$member) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $abilityModel = new AbilityModel();
        $abilities = $abilityModel->getEditorAbilities($id);
        
        $this->view('admin/members/edit', [
            'member' => $member,
            'abilities' => $abilities
        ]);
    }
    
    public function update($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $member = $this->userModel->find($id);
        
        if (!$member) {
            Session::flash('error', '用户不存在');
            redirect('/admin/members');
            return;
        }
        
        $data = [
            'email' => $_POST['email'] ?? $member['email'],
            'level' => $_POST['level'] ?? $member['level'],
            'status' => $_POST['status'] ?? $member['status'],
            'phone' => $_POST['phone'] ?? $member['phone']
        ];
        
        if (!empty($_POST['password'])) {
            $data['password'] = Auth::hashPassword($_POST['password']);
        }
        
        $this->userModel->update($id, $data);
        
        if (isset($_POST['abilities']) && is_array($_POST['abilities'])) {
            $abilityModel = new AbilityModel();
            $abilityModel->setEditorAbilities($id, $_POST['abilities']);
        }
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'member_update', "更新用户: {$member['username']}");
        
        Session::flash('success', '用户更新成功');
        redirect('/admin/members/' . $id . '/edit');
    }
    
    public function delete($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (Auth::level() < 5) {
            json_response(['success' => false, 'message' => '权限不足']);
            return;
        }
        
        $member = $this->userModel->find($id);
        
        if (!$member) {
            json_response(['success' => false, 'message' => '用户不存在']);
            return;
        }
        
        if ($member['id'] == Auth::id()) {
            json_response(['success' => false, 'message' => '不能删除自己的账户']);
            return;
        }
        
        $this->userModel->delete($id);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'member_delete', "删除用户: {$member['username']}");
        
        json_response(['success' => true, 'message' => '用户已删除']);
    }
}
