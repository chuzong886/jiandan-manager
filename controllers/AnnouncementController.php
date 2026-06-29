<?php
class AnnouncementController extends Controller {
    private $announcementModel;
    
    public function __construct() {
        $this->announcementModel = new AnnouncementModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        
        $announcements = $this->announcementModel->getAllAnnouncements($perPage + 1, ($page - 1) * $perPage);
        
        $total = $this->announcementModel->countAll();
        $lastPage = ceil($total / $perPage);
        
        $this->view('admin/announcements/index', [
            'announcements' => $announcements,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $this->view('admin/announcements/create');
    }
    
    public function store() {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'title' => 'required|min:3|max:200',
            'content' => 'required|min:10'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/admin/announcements/create');
        }
        
        $this->announcementModel->createAnnouncement([
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'type' => $_POST['type'] ?? 'info',
            'is_pinned' => !empty($_POST['is_pinned']) ? 1 : 0,
            'visible_to' => $_POST['visible_to'] ?? 'all',
            'author_id' => Auth::id(),
            'start_at' => $_POST['start_at'] ?: null,
            'end_at' => $_POST['end_at'] ?: null
        ]);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'announcement_create', "发布公告: {$_POST['title']}");
        
        Session::flash('success', '公告发布成功');
        redirect('/admin/announcements');
    }
    
    public function edit($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $announcement = $this->announcementModel->find($id);
        
        if (!$announcement) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $this->view('admin/announcements/edit', [
            'announcement' => $announcement
        ]);
    }
    
    public function update($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        $announcement = $this->announcementModel->find($id);
        
        if (!$announcement) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $errors = $this->validate($_POST, [
            'title' => 'required|min:3|max:200',
            'content' => 'required|min:10'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/admin/announcements/' . $id . '/edit');
        }
        
        $this->announcementModel->updateAnnouncement($id, [
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'type' => $_POST['type'] ?? 'info',
            'is_pinned' => !empty($_POST['is_pinned']) ? 1 : 0,
            'visible_to' => $_POST['visible_to'] ?? 'all',
            'start_at' => $_POST['start_at'] ?: null,
            'end_at' => $_POST['end_at'] ?: null
        ]);
        
        Session::flash('success', '公告更新成功');
        redirect('/admin/announcements');
    }
    
    public function delete($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $announcement = $this->announcementModel->find($id);
        
        if (!$announcement) {
            json_response(['success' => false, 'message' => '公告不存在']);
            return;
        }
        
        $this->announcementModel->delete($id);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'announcement_delete', "删除公告: {$announcement['title']}");
        
        json_response(['success' => true, 'message' => '公告已删除']);
    }
    
    public function togglePin($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $result = $this->announcementModel->togglePin($id);
        
        json_response(['success' => $result, 'message' => $result ? '已更新' : '操作失败']);
    }
    
    public function toggleActive($id) {
        $this->requireAuth();
        $this->requireLevel(4);
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $result = $this->announcementModel->toggleActive($id);
        
        json_response(['success' => $result, 'message' => $result ? '已更新' : '操作失败']);
    }
}
