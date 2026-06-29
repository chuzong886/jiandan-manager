<?php
class AbilityController extends Controller {
    private $abilityModel;
    private $videoTypeModel;
    
    public function __construct() {
        $this->abilityModel = new AbilityModel();
        $this->videoTypeModel = new VideoTypeModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(3);
        
        $abilities = $this->abilityModel->getWithVideoType();
        $videoTypes = $this->videoTypeModel->getActive();
        
        $this->view('admin/abilities/index', [
            'abilities' => $abilities,
            'videoTypes' => $videoTypes,
            'selectedVideoType' => ''
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $videoTypes = $this->videoTypeModel->getActive();
        
        $this->view('admin/abilities/create', [
            'videoTypes' => $videoTypes
        ]);
    }
    
    public function store() {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'video_type_id' => 'required|numeric',
            'name' => 'required|max:100',
            'price' => 'required|numeric'
        ]);
        
        if (!empty($errors)) {
            $videoTypes = $this->videoTypeModel->getActive();
            
            $this->view('admin/abilities/create', [
                'errors' => $errors,
                'old' => $_POST,
                'videoTypes' => $videoTypes
            ]);
            return;
        }
        
        $this->abilityModel->create([
            'video_type_id' => (int)$_POST['video_type_id'],
            'name' => $_POST['name'],
            'description' => $_POST['description'] ?? '',
            'price' => (float)$_POST['price'],
            'estimated_time' => $_POST['estimated_time'] ? (int)$_POST['estimated_time'] : null,
            'status' => $_POST['status'] ?? 'active',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'ability_create', "创建能力: {$_POST['name']}");
        
        Session::flash('success', '能力创建成功');
        redirect('/admin/abilities');
    }
    
    public function edit($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $ability = $this->abilityModel->find($id);
        
        if (!$ability) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $videoTypes = $this->videoTypeModel->getActive();
        
        $this->view('admin/abilities/edit', [
            'ability' => $ability,
            'videoTypes' => $videoTypes
        ]);
    }
    
    public function update($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $ability = $this->abilityModel->find($id);
        
        if (!$ability) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $errors = $this->validate($_POST, [
            'video_type_id' => 'required|numeric',
            'name' => 'required|max:100',
            'price' => 'required|numeric'
        ]);
        
        if (!empty($errors)) {
            $videoTypes = $this->videoTypeModel->getActive();
            
            $this->view('admin/abilities/edit', [
                'errors' => $errors,
                'old' => $_POST,
                'ability' => $ability,
                'videoTypes' => $videoTypes
            ]);
            return;
        }
        
        $this->abilityModel->update($id, [
            'video_type_id' => (int)$_POST['video_type_id'],
            'name' => $_POST['name'],
            'description' => $_POST['description'] ?? '',
            'price' => (float)$_POST['price'],
            'estimated_time' => $_POST['estimated_time'] ? (int)$_POST['estimated_time'] : null,
            'status' => $_POST['status'] ?? 'active'
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'ability_update', "更新能力: {$_POST['name']}");
        
        Session::flash('success', '能力更新成功');
        redirect('/admin/abilities');
    }
    
    public function delete($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (Auth::level() < 4) {
            json_response(['success' => false, 'message' => '权限不足']);
            return;
        }
        
        $ability = $this->abilityModel->find($id);
        
        if (!$ability) {
            json_response(['success' => false, 'message' => '能力不存在']);
            return;
        }
        
        $this->abilityModel->delete($id);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'ability_delete', "删除能力: {$ability['name']}");
        
        json_response(['success' => true, 'message' => '能力已删除']);
    }
    
    public function getByVideoType($videoTypeId) {
        $abilities = $this->abilityModel->getActiveByVideoType($videoTypeId);
        
        $this->json(['success' => true, 'data' => $abilities]);
    }
}
