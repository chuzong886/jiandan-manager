<?php
class PaymentController extends Controller {
    private $paymentModel;
    
    public function __construct() {
        $this->paymentModel = new PaymentModel();
    }
    
    public function create() {
        $this->requireAuth();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $amount = floatval($_POST['amount'] ?? 0);
        $payType = $_POST['pay_type'] ?? 'wechat';
        
        if (!in_array($payType, ['wechat', 'alipay'])) {
            json_response(['success' => false, 'message' => '不支持的支付方式']);
            return;
        }
        
        $result = $this->paymentModel->createOrder(Auth::id(), $amount, $payType);
        
        json_response($result);
    }
    
    public function notifyWechat() {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (!$data) {
            echo json_encode(['code' => 'FAIL', 'message' => '参数错误']);
            exit;
        }
        
        $headers = getallheaders();
        $timestamp = $headers['Wechatpay-Timestamp'] ?? '';
        $nonce = $headers['Wechatpay-Nonce'] ?? '';
        $signature = $headers['Wechatpay-Signature'] ?? '';
        
        $config = $this->paymentModel->getConfig('wechat');
        if (!$config) {
            echo json_encode(['code' => 'FAIL', 'message' => '配置错误']);
            exit;
        }
        
        if (!$this->paymentModel->verifyWechatNotify($input, $signature, $timestamp, $nonce, $config)) {
            echo json_encode(['code' => 'FAIL', 'message' => '签名验证失败']);
            exit;
        }
        
        $resource = $data['resource'] ?? [];
        $cipherText = $resource['ciphertext'] ?? '';
        $associatedData = $resource['associated_data'] ?? '';
        $nonce = $resource['nonce'] ?? '';
        
        $decrypted = $this->decryptWechatData($cipherText, $associatedData, $nonce, $config['api_key']);
        $orderData = json_decode($decrypted, true);
        
        if (!$orderData) {
            echo json_encode(['code' => 'FAIL', 'message' => '解密失败']);
            exit;
        }
        
        $payId = $orderData['out_trade_no'] ?? '';
        $tradeState = $orderData['trade_state'] ?? '';
        $amount = ($orderData['amount']['total'] ?? 0) / 100;
        
        if ($tradeState === 'SUCCESS') {
            $payment = $this->paymentModel->getPaymentByPayId($payId);
            
            if ($payment && $payment['status'] === 'pending') {
                $this->paymentModel->updatePaymentStatus($payId, 'completed', $amount);
                
                $userModel = new UserModel();
                $user = $userModel->find($payment['user_id']);
                
                if ($user) {
                    $oldBalance = $user['balance'];
                    $newBalance = $oldBalance + $amount;
                    
                    $userModel->update($payment['user_id'], ['balance' => $newBalance]);
                    
                    $transactionModel = new TransactionModel();
                    $transactionModel->create([
                        'user_id' => $payment['user_id'],
                        'type' => 'recharge',
                        'amount' => $amount,
                        'balance_before' => $oldBalance,
                        'balance_after' => $newBalance,
                        'description' => '在线充值 #' . $payId,
                        'status' => 'completed',
                        'created_at' => date('Y-m-d H:i:s')
                    ]);
                    
                    $mailer = new Mailer();
                    if ($user && !empty($user['email'])) {
                        $mailer->sendRechargeSuccess($user['email'], [
                            'amount' => $amount,
                            'rechargeTime' => date('Y-m-d H:i:s'),
                            'balance' => $newBalance,
                            'walletUrl' => url('/wallet')
                        ]);
                    }
                }
            }
        }
        
        echo json_encode(['code' => 'SUCCESS', 'message' => '成功']);
    }
    
    public function notifyAlipay() {
        $data = $_POST;
        
        if (empty($data)) {
            echo 'fail';
            exit;
        }
        
        $config = $this->paymentModel->getConfig('alipay');
        if (!$config) {
            echo 'fail';
            exit;
        }
        
        $publicKey = $config['public_key_path'];
        if (!$this->paymentModel->verifyAlipayNotify($data, $publicKey)) {
            echo 'fail';
            exit;
        }
        
        $payId = $data['out_trade_no'] ?? '';
        $tradeStatus = $data['trade_status'] ?? '';
        $amount = floatval($data['total_amount'] ?? 0);
        
        if ($tradeStatus === 'TRADE_SUCCESS' || $tradeStatus === 'TRADE_FINISHED') {
            $payment = $this->paymentModel->getPaymentByPayId($payId);
            
            if ($payment && $payment['status'] === 'pending') {
                $this->paymentModel->updatePaymentStatus($payId, 'completed', $amount);
                
                $userModel = new UserModel();
                $user = $userModel->find($payment['user_id']);
                
                if ($user) {
                    $oldBalance = $user['balance'];
                    $newBalance = $oldBalance + $amount;
                    
                    $userModel->update($payment['user_id'], ['balance' => $newBalance]);
                    
                    $transactionModel = new TransactionModel();
                    $transactionModel->create([
                        'user_id' => $payment['user_id'],
                        'type' => 'recharge',
                        'amount' => $amount,
                        'balance_before' => $oldBalance,
                        'balance_after' => $newBalance,
                        'description' => '在线充值 #' . $payId,
                        'status' => 'completed',
                        'created_at' => date('Y-m-d H:i:s')
                    ]);
                    
                    $mailer = new Mailer();
                    if ($user && !empty($user['email'])) {
                        $mailer->sendRechargeSuccess($user['email'], [
                            'amount' => $amount,
                            'rechargeTime' => date('Y-m-d H:i:s'),
                            'balance' => $newBalance,
                            'walletUrl' => url('/wallet')
                        ]);
                    }
                }
            }
        }
        
        echo 'success';
    }
    
    private function decryptWechatData($cipherText, $associatedData, $nonce, $apiKey) {
        $ciphertext = base64_decode($cipherText);
        
        if (strlen($ciphertext) < 16) {
            return false;
        }
        
        $iv = substr($ciphertext, 0, 16);
        $ciphertext = substr($ciphertext, 16);
        
        $plaintext = openssl_decrypt(
            $ciphertext,
            'AES-256-GCM',
            $apiKey,
            OPENSSL_RAW_DATA,
            $iv,
            $associatedData . $nonce
        );
        
        return $plaintext;
    }
    
    public function check($payId) {
        $this->requireAuth();
        
        header('Content-Type: application/json');
        
        $payment = $this->paymentModel->getPaymentByPayId($payId);
        
        if (!$payment) {
            echo json_encode(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($payment['status'] === 'completed') {
            $reallyPrice = floatval($payment['really_amount'] ?? $payment['amount']);
            echo json_encode([
                'success' => true, 
                'paid' => true, 
                'message' => '支付已完成',
                'amount' => $reallyPrice
            ]);
            return;
        }
        
        echo json_encode(['success' => true, 'paid' => false, 'message' => '等待支付']);
    }
    
    public function qrcode($payId) {
        $this->requireAuth();
        
        $payment = $this->paymentModel->getPaymentByPayId($payId);
        
        if (!$payment) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $this->view('payment/qrcode', [
            'payment' => $payment
        ]);
    }
    
    public function history() {
        $this->requireAuth();
        
        $payments = $this->paymentModel->getUserPayments(Auth::id(), 20);
        
        $this->view('payment/history', [
            'payments' => $payments
        ]);
    }
    
    public function cancel($payId) {
        $this->requireAuth();
        
        $payment = $this->paymentModel->getPaymentByPayId($payId);
        
        if (!$payment) {
            echo json_encode(['success' => false, 'message' => '订单不存在']);
            return;
        }
        
        if ($payment['status'] === 'completed') {
            echo json_encode(['success' => false, 'message' => '订单已完成，无法取消']);
            return;
        }
        
        $this->paymentModel->updatePaymentStatus($payId, 'closed');
        
        echo json_encode(['success' => true, 'message' => '订单已取消']);
    }
}
