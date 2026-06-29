<?php
class PaymentConfigController extends Controller {
    private $paymentModel;
    
    public function __construct() {
        $this->paymentModel = new PaymentModel();
    }
    
    public function index() {
        $this->requireAuth();
        $this->requireLevel(4);
        
        $configs = $this->paymentModel->getAllConfigs();
        
        $this->view('admin/payment-configs/index', [
            'configs' => $configs
        ]);
    }
    
    public function update($payType) {
        $this->requireAuth();
        $this->requireLevel(4);
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        if (!in_array($payType, ['wechat', 'alipay'])) {
            json_response(['success' => false, 'message' => '不支持的支付类型']);
            return;
        }
        
        $data = [
            'app_id' => trim($_POST['app_id'] ?? ''),
            'mch_id' => trim($_POST['mch_id'] ?? ''),
            'api_key' => trim($_POST['api_key'] ?? ''),
            'cert_path' => trim($_POST['cert_path'] ?? ''),
            'key_path' => trim($_POST['key_path'] ?? ''),
            'public_key_path' => trim($_POST['public_key_path'] ?? ''),
            'notify_url' => trim($_POST['notify_url'] ?? ''),
            'is_enabled' => isset($_POST['is_enabled']) ? 1 : 0
        ];
        
        if (empty($data['app_id']) || empty($data['api_key']) || empty($data['notify_url'])) {
            json_response(['success' => false, 'message' => '请填写必填项']);
            return;
        }
        
        if ($payType === 'wechat' && empty($data['mch_id'])) {
            json_response(['success' => false, 'message' => '请填写商户号']);
            return;
        }
        
        $result = $this->paymentModel->updateConfig($payType, $data);
        
        if ($result) {
            json_response(['success' => true, 'message' => '配置保存成功']);
        } else {
            json_response(['success' => false, 'message' => '配置保存失败']);
        }
    }
    
    public function test($payType) {
        $this->requireAuth();
        $this->requireLevel(4);
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $config = $this->paymentModel->getConfig($payType);
        
        if (!$config) {
            json_response(['success' => false, 'message' => '配置不存在']);
            return;
        }
        
        $errors = [];
        
        if (empty($config['app_id'])) {
            $errors[] = '应用ID未配置';
        }
        
        if (empty($config['api_key'])) {
            $errors[] = 'API密钥未配置';
        }
        
        if (empty($config['notify_url'])) {
            $errors[] = '回调地址未配置';
        }
        
        if ($payType === 'wechat' && empty($config['mch_id'])) {
            $errors[] = '商户号未配置';
        }
        
        if (empty($errors)) {
            json_response(['success' => true, 'message' => '配置检查通过']);
        } else {
            json_response(['success' => false, 'message' => '配置不完整', 'errors' => $errors]);
        }
    }
}
