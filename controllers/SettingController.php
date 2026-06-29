<?php
class SettingController extends Controller {
    private $settingModel;
    
    public function __construct() {
        $this->settingModel = new SettingModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireAdmin();
        
        $settings = $this->settingModel->getAll();
        
        $this->view('admin/settings/index', [
            'settings' => $settings
        ]);
    }
    
    public function update() {
        $this->requireAuth();
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/admin/settings');
        }
        
        $settings = $this->settingModel->getAll();
        
        // 处理站点设置 - 只更新实际有值的字段
        if (isset($_POST['site_name']) && trim($_POST['site_name']) !== '') {
            $this->settingModel->set('site_name', trim($_POST['site_name']));
        }
        
        // 只有当home_html字段有值且不为空时才更新
        if (isset($_POST['home_html']) && trim($_POST['home_html']) !== '') {
            $this->settingModel->set('home_html', trim($_POST['home_html']));
        }
        
        // 处理站点图标上传
        if (isset($_FILES['site_icon']) && $_FILES['site_icon']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 2 * 1024 * 1024;
            
            if (!in_array($_FILES['site_icon']['type'], $allowedTypes)) {
                Session::flash('error', '只支持 JPG、PNG、GIF、WEBP 格式的图片');
                redirect('/admin/settings');
            }
            
            if ($_FILES['site_icon']['size'] > $maxSize) {
                Session::flash('error', '图片大小不能超过 2MB');
                redirect('/admin/settings');
            }
            
            $ext = strtolower(pathinfo($_FILES['site_icon']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                Session::flash('error', '文件扩展名无效');
                redirect('/admin/settings');
            }
            
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = 'site_icon_' . time() . '.' . $ext;
            $uploadPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['site_icon']['tmp_name'], $uploadPath)) {
                $this->settingModel->set('site_icon', '/uploads/' . $fileName);
            }
        }
        
        Session::flash('success', '站点设置已更新');
        redirect('/admin/settings');
    }
    
    public function resetHome() {
        $this->requireAuth();
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/admin/settings');
        }
        
        $this->settingModel->set('home_html', '');
        
        Session::flash('success', '已重置为默认主页');
        redirect('/admin/settings');
    }
}
