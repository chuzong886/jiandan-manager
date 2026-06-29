<?php
class EditorListController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function index() {
        $this->requireAuth();
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;
        
        $editors = $this->userModel->getEditorsWithStats($perPage, $offset);
        $total = $this->userModel->count('level = ?', [3]);
        $lastPage = ceil($total / $perPage);
        
        $favorites = $this->userModel->getUserFavorites(Auth::id());
        
        $this->view('editors/index', [
            'editors' => $editors,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'favorites' => $favorites
        ]);
    }
    
    public function toggleFavorite($editorId) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $editor = $this->userModel->find($editorId);
        if (!$editor || $editor['level'] != 3) {
            json_response(['success' => false, 'message' => '剪辑师不存在']);
            return;
        }
        
        $isFavorited = $this->userModel->toggleFavorite(Auth::id(), $editorId);
        
        json_response(['success' => true, 'favorited' => $isFavorited, 'message' => $isFavorited ? '已收藏' : '已取消收藏']);
    }
    
    public function show($id) {
        $this->requireAuth();
        
        $editor = $this->userModel->getEditorDetail($id);
        
        if (!$editor || $editor['level'] != 3) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $isFavorited = $this->userModel->isFavorited(Auth::id(), $id);
        
        $abilityModel = new AbilityModel();
        $abilities = $abilityModel->getEditorAbilities($id);
        
        $this->view('editors/show', [
            'editor' => $editor,
            'isFavorited' => $isFavorited,
            'abilities' => $abilities
        ]);
    }
}
