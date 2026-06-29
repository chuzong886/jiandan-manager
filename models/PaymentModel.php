<?php
class PaymentModel extends Model {
    const MIN_AMOUNT = 1;
    const MAX_AMOUNT = 100000;
    
    public function __construct() {
        parent::__construct('payments');
    }
    
    public function getConfig($payType) {
        $sql = "SELECT * FROM {prefix}payment_configs WHERE pay_type = ?";
        return $this->db->fetch($sql, [$payType]);
    }
    
    public function getAllConfigs() {
        $sql = "SELECT * FROM {prefix}payment_configs ORDER BY pay_type";
        $configs = $this->db->fetchAll($sql);
        
        $result = [];
        $defaultConfig = [
            'pay_type' => '',
            'app_id' => '',
            'mch_id' => '',
            'api_key' => '',
            'cert_path' => '',
            'key_path' => '',
            'public_key_path' => '',
            'notify_url' => '',
            'is_enabled' => 0
        ];
        
        $hasWechat = false;
        $hasAlipay = false;
        
        foreach ($configs as $config) {
            $result[$config['pay_type']] = $config;
            if ($config['pay_type'] === 'wechat') {
                $hasWechat = true;
            } elseif ($config['pay_type'] === 'alipay') {
                $hasAlipay = true;
            }
        }
        
        if (!$hasWechat) {
            $wechatConfig = $defaultConfig;
            $wechatConfig['pay_type'] = 'wechat';
            $wechatConfig['notify_url'] = url('/payment/notify/wechat');
            $result['wechat'] = $wechatConfig;
        }
        
        if (!$hasAlipay) {
            $alipayConfig = $defaultConfig;
            $alipayConfig['pay_type'] = 'alipay';
            $alipayConfig['notify_url'] = url('/payment/notify/alipay');
            $result['alipay'] = $alipayConfig;
        }
        
        return $result;
    }
    
    public function updateConfig($payType, $data) {
        $existing = $this->getConfig($payType);
        
        $configData = [
            'pay_type' => $payType,
            'app_id' => $data['app_id'],
            'mch_id' => $data['mch_id'] ?? null,
            'api_key' => $data['api_key'],
            'cert_path' => $data['cert_path'] ?? null,
            'key_path' => $data['key_path'] ?? null,
            'public_key_path' => $data['public_key_path'] ?? null,
            'notify_url' => $data['notify_url'],
            'is_enabled' => isset($data['is_enabled']) ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($existing) {
            return $this->db->update('payment_configs', $configData, 'pay_type = ?', [$payType]);
        } else {
            $configData['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('payment_configs', $configData);
        }
    }
    
    public function createOrder($userId, $amount, $payType) {
        if ($amount < self::MIN_AMOUNT || $amount > self::MAX_AMOUNT) {
            return ['success' => false, 'message' => '充值金额必须在 ' . self::MIN_AMOUNT . ' 到 ' . self::MAX_AMOUNT . ' 元之间'];
        }
        
        $config = $this->getConfig($payType);
        if (!$config || !$config['is_enabled']) {
            return ['success' => false, 'message' => '支付方式暂不可用'];
        }
        
        $payId = 'PAY' . date('YmdHis') . rand(1000, 9999);
        
        $paymentData = [
            'user_id' => $userId,
            'pay_id' => $payId,
            'amount' => $amount,
            'pay_type' => $payType,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->insert('payments', $paymentData);
        
        if ($payType === 'wechat') {
            $result = $this->createWechatOrder($config, $payId, $amount);
        } else {
            $result = $this->createAlipayOrder($config, $payId, $amount);
        }
        
        if ($result['success']) {
            $this->db->update('payments', [
                'order_id' => $result['order_id'],
                'pay_url' => $result['code_url']
            ], 'pay_id = ?', [$payId]);
            
            return [
                'success' => true,
                'pay_id' => $payId,
                'order_id' => $result['order_id'],
                'code_url' => $result['code_url'],
                'pay_url' => $result['code_url']
            ];
        }
        
        return $result;
    }
    
    private function createWechatOrder($config, $payId, $amount) {
        $url = 'https://api.mch.weixin.qq.com/v3/pay/transactions/native';
        
        $data = [
            'appid' => $config['app_id'],
            'mchid' => $config['mch_id'],
            'description' => '账户充值',
            'out_trade_no' => $payId,
            'notify_url' => $config['notify_url'],
            'amount' => [
                'total' => intval($amount * 100),
                'currency' => 'CNY'
            ]
        ];
        
        $json = json_encode($data);
        $timestamp = time();
        $nonce = $this->generateNonce();
        $signature = $this->signWechat($json, $timestamp, $nonce, $config['api_key']);
        
        $authorization = sprintf(
            'WECHATPAY2-SHA256-RSA2048 mchid="%s",nonce_str="%s",timestamp="%d",serial_no="%s",signature="%s"',
            $config['mch_id'],
            $nonce,
            $timestamp,
            $config['cert_path'],
            $signature
        );
        
        $headers = [
            'Authorization: ' . $authorization,
            'Content-Type: application/json',
            'Accept: application/json',
            'User-Agent: Mozilla/5.0'
        ];
        
        $response = $this->httpPost($url, $json, $headers);
        $result = json_decode($response, true);
        
        if (isset($result['code_url'])) {
            return [
                'success' => true,
                'order_id' => $result['prepay_id'] ?? '',
                'code_url' => $result['code_url']
            ];
        }
        
        return [
            'success' => false,
            'message' => $result['message'] ?? '创建订单失败'
        ];
    }
    
    private function createAlipayOrder($config, $payId, $amount) {
        $url = 'https://openapi.alipay.com/gateway.do';
        
        $data = [
            'app_id' => $config['app_id'],
            'method' => 'alipay.trade.precreate',
            'format' => 'JSON',
            'charset' => 'utf-8',
            'sign_type' => 'RSA2',
            'timestamp' => date('Y-m-d H:i:s'),
            'version' => '1.0',
            'notify_url' => $config['notify_url'],
            'biz_content' => json_encode([
                'out_trade_no' => $payId,
                'total_amount' => $amount,
                'subject' => '账户充值'
            ])
        ];
        
        $data['sign'] = $this->signAlipay($data, $config['api_key']);
        
        $response = $this->httpPost($url, http_build_query($data));
        $result = json_decode($response, true);
        
        if (isset($result['alipay_trade_precreate_response'])) {
            $response = $result['alipay_trade_precreate_response'];
            
            if ($response['code'] == '10000') {
                return [
                    'success' => true,
                    'order_id' => $response['out_trade_no'],
                    'code_url' => $response['qr_code']
                ];
            }
            
            return [
                'success' => false,
                'message' => $response['sub_msg'] ?? $response['msg'] ?? '创建订单失败'
            ];
        }
        
        return [
            'success' => false,
            'message' => '创建订单失败'
        ];
    }
    
    private function generateNonce() {
        return md5(uniqid(mt_rand(), true));
    }
    
    private function signWechat($data, $timestamp, $nonce, $apiKey) {
        $message = $timestamp . "\n" . $nonce . "\n" . $data . "\n";
        return base64_encode(hash('sha256', $message . $apiKey, true));
    }
    
    private function signAlipay($data, $privateKey) {
        ksort($data);
        $stringToBeSigned = '';
        foreach ($data as $k => $v) {
            if ($k != 'sign' && $v != '' && !is_array($v)) {
                $stringToBeSigned .= "$k=$v&";
            }
        }
        $stringToBeSigned = rtrim($stringToBeSigned, '&');
        
        openssl_sign($stringToBeSigned, $sign, $privateKey, OPENSSL_ALGO_SHA256);
        return base64_encode($sign);
    }
    
    private function httpPost($url, $data, $headers = []) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
    
    public function getPaymentByPayId($payId) {
        $sql = "SELECT * FROM {prefix}{$this->table} WHERE pay_id = ?";
        return $this->db->fetch($sql, [$payId]);
    }
    
    public function updatePaymentStatus($payId, $status, $reallyAmount = null) {
        $data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($status === 'completed') {
            $data['paid_at'] = date('Y-m-d H:i:s');
        }
        
        if ($reallyAmount !== null) {
            $data['really_amount'] = $reallyAmount;
        }
        
        return $this->db->update($this->table, $data, 'pay_id = ?', [$payId]);
    }
    
    public function getUserPayments($userId, $limit = 20, $offset = 0) {
        $sql = "SELECT * FROM {prefix}{$this->table} 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$userId, $limit, $offset]);
    }
    
    public function verifyWechatNotify($data, $signature, $timestamp, $nonce, $config) {
        $message = $timestamp . "\n" . $nonce . "\n" . $data . "\n";
        $expectedSignature = base64_encode(hash('sha256', $message . $config['api_key'], true));
        
        return $signature === $expectedSignature;
    }
    
    public function verifyAlipayNotify($data, $publicKey) {
        $sign = $data['sign'];
        unset($data['sign']);
        unset($data['sign_type']);
        
        ksort($data);
        $stringToBeSigned = '';
        foreach ($data as $k => $v) {
            if ($v != '' && !is_array($v)) {
                $stringToBeSigned .= "$k=$v&";
            }
        }
        $stringToBeSigned = rtrim($stringToBeSigned, '&');
        
        $result = openssl_verify($stringToBeSigned, base64_decode($sign), $publicKey, OPENSSL_ALGO_SHA256);
        return $result === 1;
    }
}
