<?php
class VideoTypeController extends Controller {
    private $videoTypeModel;
    private $abilityModel;
    
    public function __construct() {
        $this->videoTypeModel = new VideoTypeModel();
        $this->abilityModel = new AbilityModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $videoTypes = $this->videoTypeModel->getWithPriceRange();
        
        $this->view('admin/video-types/index', [
            'videoTypes' => $videoTypes
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $this->view('admin/video-types/create');
    }
    
    public function store() {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'name' => 'required|max:100'
        ]);
        
        if (!empty($errors)) {
            $this->view('admin/video-types/create', [
                'errors' => $errors,
                'old' => $_POST
            ]);
            return;
        }
        
        $this->videoTypeModel->create([
            'name' => $_POST['name'],
            'description' => $_POST['description'] ?? '',
            'icon' => $_POST['icon'] ?? '',
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $_POST['status'] ?? 'active',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'video_type_create', "创建视频类型: {$_POST['name']}");
        
        Session::flash('success', '视频类型创建成功');
        redirect('/admin/video-types');
    }
    
    public function edit($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $videoType = $this->videoTypeModel->find($id);
        
        if (!$videoType) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $this->view('admin/video-types/edit', [
            'videoType' => $videoType
        ]);
    }
    
    public function update($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $videoType = $this->videoTypeModel->find($id);
        
        if (!$videoType) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $errors = $this->validate($_POST, [
            'name' => 'required|max:100'
        ]);
        
        if (!empty($errors)) {
            $this->view('admin/video-types/edit', [
                'errors' => $errors,
                'old' => $_POST,
                'videoType' => $videoType
            ]);
            return;
        }
        
        $this->videoTypeModel->update($id, [
            'name' => $_POST['name'],
            'description' => $_POST['description'] ?? '',
            'icon' => $_POST['icon'] ?? '',
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $_POST['status'] ?? 'active'
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'video_type_update', "更新视频类型: {$_POST['name']}");
        
        Session::flash('success', '视频类型更新成功');
        redirect('/admin/video-types');
    }
    
    public function delete($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (Auth::level() < 5) {
            json_response(['success' => false, 'message' => '权限不足']);
            return;
        }
        
        $videoType = $this->videoTypeModel->find($id);
        
        if (!$videoType) {
            json_response(['success' => false, 'message' => '视频类型不存在']);
            return;
        }
        
        $this->videoTypeModel->delete($id);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'video_type_delete', "删除视频类型: {$videoType['name']}");
        
        json_response(['success' => true, 'message' => '视频类型已删除']);
    }
}
