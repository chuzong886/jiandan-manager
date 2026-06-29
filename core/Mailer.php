<?php
class Mailer {
    private $host;
    private $port;
    private $user;
    private $pass;
    private $from;
    private $fromName;
    private $socket;
    
    public function __construct() {
        $settingModel = new SettingModel();
        $this->host = $settingModel->get('smtp_host');
        $this->port = intval($settingModel->get('smtp_port')) ?: 587;
        $this->user = $settingModel->get('smtp_user');
        $this->pass = $settingModel->get('smtp_pass');
        $this->from = $settingModel->get('smtp_from') ?: $this->user;
        $this->fromName = $settingModel->get('smtp_from_name') ?: SITE_NAME;
    }
    
    public function send($to, $subject, $body, $isHtml = true) {
        if (empty($this->host) || empty($this->user) || empty($this->pass)) {
            return $this->sendWithMail($to, $subject, $body, $isHtml);
        }
        
        return $this->sendWithSmtp($to, $subject, $body, $isHtml);
    }
    
    private function sendWithSmtp($to, $subject, $body, $isHtml = true) {
        $useSSL = ($this->port == 465);
        
        $protocol = $useSSL ? 'ssl://' : '';
        $this->socket = @fsockopen($protocol . $this->host, $this->port, $errno, $errstr, 30);
        
        if (!$this->socket) {
            error_log("SMTP连接失败: {$errstr} ({$errno})");
            return false;
        }
        
        $response = $this->readResponse();
        if (substr($response, 0, 3) != '220') {
            error_log("SMTP连接响应错误: {$response}");
            fclose($this->socket);
            return false;
        }
        
        $this->sendCommand("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
        $response = $this->readResponse();
        
        if (!$useSSL && strpos($response, 'STARTTLS') !== false) {
            $this->sendCommand("STARTTLS");
            $response = $this->readResponse();
            
            if (substr($response, 0, 3) == '220') {
                stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                $this->sendCommand("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
                $this->readResponse();
            }
        }
        
        $this->sendCommand("AUTH LOGIN");
        $response = $this->readResponse();
        if (substr($response, 0, 3) != '334') {
            error_log("SMTP认证失败: {$response}");
            fclose($this->socket);
            return false;
        }
        
        $this->sendCommand(base64_encode($this->user));
        $this->readResponse();
        
        $this->sendCommand(base64_encode($this->pass));
        $response = $this->readResponse();
        if (substr($response, 0, 3) != '235') {
            error_log("SMTP登录失败: {$response}");
            fclose($this->socket);
            return false;
        }
        
        $this->sendCommand("MAIL FROM:<{$this->from}>");
        $response = $this->readResponse();
        if (substr($response, 0, 3) != '250') {
            error_log("SMTP MAIL FROM错误: {$response}");
            fclose($this->socket);
            return false;
        }
        
        $this->sendCommand("RCPT TO:<{$to}>");
        $response = $this->readResponse();
        if (substr($response, 0, 3) != '250') {
            error_log("SMTP RCPT TO错误: {$response}");
            fclose($this->socket);
            return false;
        }
        
        $this->sendCommand("DATA");
        $response = $this->readResponse();
        if (substr($response, 0, 3) != '354') {
            error_log("SMTP DATA错误: {$response}");
            fclose($this->socket);
            return false;
        }
        
        $email = $this->buildEmail($to, $subject, $body, $isHtml);
        $this->sendCommand($email);
        $response = $this->readResponse();
        
        $this->sendCommand("QUIT");
        fclose($this->socket);
        
        return substr($response, 0, 3) == '250';
    }
    
    private function buildEmail($to, $subject, $body, $isHtml) {
        $boundary = md5(time() . rand(1000, 9999));
        
        $headers = [
            "From: =?UTF-8?B?" . base64_encode($this->fromName) . "?= <{$this->from}>",
            "To: <{$to}>",
            "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=",
            "MIME-Version: 1.0",
            "Date: " . date('r'),
            "Message-ID: <" . uniqid() . "@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ">",
            "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
        ];
        
        $headerStr = implode("\r\n", $headers);
        
        $textBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $body));
        
        $email = $headerStr . "\r\n\r\n";
        $email .= "--{$boundary}\r\n";
        $email .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $email .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $email .= chunk_split(base64_encode($textBody)) . "\r\n";
        
        if ($isHtml) {
            $email .= "--{$boundary}\r\n";
            $email .= "Content-Type: text/html; charset=UTF-8\r\n";
            $email .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $email .= chunk_split(base64_encode($body)) . "\r\n";
        }
        
        $email .= "--{$boundary}--\r\n.";
        
        return $email;
    }
    
    private function sendCommand($command) {
        fwrite($this->socket, $command . "\r\n");
    }
    
    private function readResponse() {
        $response = '';
        while ($line = fgets($this->socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) == ' ') {
                break;
            }
        }
        return $response;
    }
    
    private function sendWithMail($to, $subject, $body, $isHtml = true) {
        $headers = [
            'From' => $this->fromName . ' <' . $this->from . '>',
            'Reply-To' => $this->from,
            'MIME-Version' => '1.0',
            'Content-Type' => ($isHtml ? 'text/html' : 'text/plain') . '; charset=UTF-8',
            'X-Mailer' => 'PHP/' . phpversion()
        ];
        
        $headerStr = '';
        foreach ($headers as $key => $value) {
            $headerStr .= $key . ': ' . $value . "\r\n";
        }
        
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        
        return mail($to, $encodedSubject, $body, $headerStr);
    }
    
    public function isConfigured() {
        return !empty($this->host) && !empty($this->user) && !empty($this->pass);
    }
    
    public function testConnection() {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'SMTP未配置'];
        }
        
        $ports = [$this->port];
        if ($this->port != 25) $ports[] = 25;
        if ($this->port != 465) $ports[] = 465;
        if ($this->port != 587) $ports[] = 587;
        
        foreach ($ports as $port) {
            $result = $this->testPort($port);
            if ($result['success']) {
                return $result;
            }
        }
        
        return [
            'success' => false, 
            'message' => '所有端口连接失败 (已尝试: ' . implode(', ', $ports) . ')'
        ];
    }
    
    private function testPort($port) {
        $useSSL = ($port == 465);
        $protocol = $useSSL ? 'ssl://' : '';
        
        $socket = @fsockopen($protocol . $this->host, $port, $errno, $errstr, 10);
        
        if (!$socket) {
            return [
                'success' => false, 
                'message' => "端口 {$port} 连接失败: {$errstr} ({$errno})"
            ];
        }
        
        $response = fgets($socket, 515);
        
        if ($useSSL) {
            fwrite($socket, "EHLO test\r\n");
            $response = fgets($socket, 515);
        }
        
        fwrite($socket, "QUIT\r\n");
        fclose($socket);
        
        if (substr($response, 0, 3) == '220') {
            return [
                'success' => true, 
                'message' => "端口 {$port} 连接成功！"
            ];
        }
        
        return [
            'success' => false, 
            'message' => "端口 {$port} 响应异常"
        ];
    }
    
    public static function renderTemplate($template, $data = []) {
        $settingModel = new SettingModel();
        $siteName = $settingModel->get('site_name') ?: SITE_NAME;
        $siteUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        
        $defaultData = [
            'siteName' => $siteName,
            'siteUrl' => $siteUrl,
            'year' => date('Y')
        ];
        
        $data = array_merge($defaultData, $data);
        
        $html = '<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, \'Helvetica Neue\', Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding: 20px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px;">' . htmlspecialchars($data['siteName']) . '</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 40px 30px;">
                            ' . $template . '
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px 30px; text-align: center; border-radius: 0 0 8px 8px;">
                            <p style="margin: 0; color: #6c757d; font-size: 14px;">
                                © ' . $data['year'] . ' ' . htmlspecialchars($data['siteName']) . ' - 订单排单管理系统
                            </p>
                            <p style="margin: 10px 0 0 0; color: #adb5bd; font-size: 12px;">
                                此邮件由系统自动发送，请勿直接回复
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
        
        return $html;
    }
    
    public function sendTicketReply($to, $data) {
        $template = '
            <h2 style="margin-top: 0; color: #333;">工单回复通知</h2>
            <p style="color: #666;">您好，您的工单有新的回复：</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="15" style="background-color: #f8f9fa; border-radius: 6px; margin: 20px 0;">
                <tr>
                    <td style="color: #333;">
                        <strong>工单号：</strong>' . htmlspecialchars($data['ticketNo']) . '<br>
                        <strong>工单主题：</strong>' . htmlspecialchars($data['subject']) . '<br>
                        <strong>回复人：</strong>' . htmlspecialchars($data['replier']) . '<br>
                        <strong>回复时间：</strong>' . htmlspecialchars($data['replyTime']) . '
                    </td>
                </tr>
            </table>
            <p style="color: #666;"><strong>回复内容：</strong></p>
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 6px; color: #333; margin-bottom: 20px;">
                ' . nl2br(htmlspecialchars($data['content'])) . '
            </div>
            <p style="color: #666;">请登录系统查看详情。</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center">
                        <a href="' . htmlspecialchars($data['ticketUrl']) . '" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 500;">查看工单详情</a>
                    </td>
                </tr>
            </table>
        ';
        
        $html = self::renderTemplate($template);
        return $this->send($to, '工单回复通知 - ' . $data['ticketNo'], $html);
    }
    
    public function sendTicketAssigned($to, $data) {
        $template = '
            <h2 style="margin-top: 0; color: #333;">工单分配通知</h2>
            <p style="color: #666;">您好，有新的工单已分配给您：</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="15" style="background-color: #f8f9fa; border-radius: 6px; margin: 20px 0;">
                <tr>
                    <td style="color: #333;">
                        <strong>工单号：</strong>' . htmlspecialchars($data['ticketNo']) . '<br>
                        <strong>工单主题：</strong>' . htmlspecialchars($data['subject']) . '<br>
                        <strong>分类：</strong>' . htmlspecialchars($data['category']) . '<br>
                        <strong>优先级：</strong>' . htmlspecialchars($data['priority']) . '<br>
                        <strong>创建人：</strong>' . htmlspecialchars($data['creator']) . '<br>
                        <strong>创建时间：</strong>' . htmlspecialchars($data['createdAt']) . '
                    </td>
                </tr>
            </table>
            <p style="color: #666;"><strong>工单内容：</strong></p>
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 6px; color: #333; margin-bottom: 20px;">
                ' . nl2br(htmlspecialchars($data['content'])) . '
            </div>
            <p style="color: #666;">请及时处理该工单。</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center">
                        <a href="' . htmlspecialchars($data['ticketUrl']) . '" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 500;">查看工单详情</a>
                    </td>
                </tr>
            </table>
        ';
        
        $html = self::renderTemplate($template);
        return $this->send($to, '工单分配通知 - ' . $data['ticketNo'], $html);
    }
    
    public function sendOrderStatusChanged($to, $data) {
        $template = '
            <h2 style="margin-top: 0; color: #333;">订单状态变更通知</h2>
            <p style="color: #666;">您好，您的订单状态已更新：</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="15" style="background-color: #f8f9fa; border-radius: 6px; margin: 20px 0;">
                <tr>
                    <td style="color: #333;">
                        <strong>订单号：</strong>' . htmlspecialchars($data['orderNo']) . '<br>
                        <strong>原状态：</strong>' . htmlspecialchars($data['oldStatus']) . '<br>
                        <strong>新状态：</strong>' . htmlspecialchars($data['newStatus']) . '<br>
                        <strong>更新时间：</strong>' . htmlspecialchars($data['updatedAt']) . '
                    </td>
                </tr>
            </table>';
        
        if (!empty($data['note'])) {
            $template .= '
            <p style="color: #666;"><strong>备注：</strong></p>
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 6px; color: #333; margin-bottom: 20px;">
                ' . nl2br(htmlspecialchars($data['note'])) . '
            </div>';
        }
        
        $template .= '
            <p style="color: #666;">请登录系统查看订单详情。</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center">
                        <a href="' . htmlspecialchars($data['orderUrl']) . '" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 500;">查看订单详情</a>
                    </td>
                </tr>
            </table>
        ';
        
        $html = self::renderTemplate($template);
        return $this->send($to, '订单状态变更通知 - ' . $data['orderNo'], $html);
    }
    
    public function sendRechargeSuccess($to, $data) {
        $template = '
            <h2 style="margin-top: 0; color: #333;">充值成功通知</h2>
            <p style="color: #666;">您好，您的账户充值已成功：</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="15" style="background-color: #f8f9fa; border-radius: 6px; margin: 20px 0;">
                <tr>
                    <td style="color: #333;">
                        <strong>充值金额：</strong><span style="color: #28a745; font-size: 18px; font-weight: bold;">¥' . number_format($data['amount'], 2) . '</span><br>
                        <strong>充值时间：</strong>' . htmlspecialchars($data['rechargeTime']) . '<br>
                        <strong>当前余额：</strong><span style="color: #28a745; font-size: 18px; font-weight: bold;">¥' . number_format($data['balance'], 2) . '</span>
                    </td>
                </tr>
            </table>
            <p style="color: #666;">感谢您的支持！</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center">
                        <a href="' . htmlspecialchars($data['walletUrl']) . '" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 500;">查看我的钱包</a>
                    </td>
                </tr>
            </table>
        ';
        
        $html = self::renderTemplate($template);
        return $this->send($to, '充值成功通知', $html);
    }
    
    public function sendWithdrawalSuccess($to, $data) {
        $template = '
            <h2 style="margin-top: 0; color: #333;">提现到账通知</h2>
            <p style="color: #666;">您好，您的提现申请已处理完成：</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="15" style="background-color: #f8f9fa; border-radius: 6px; margin: 20px 0;">
                <tr>
                    <td style="color: #333;">
                        <strong>提现金额：</strong><span style="color: #28a745; font-size: 18px; font-weight: bold;">¥' . number_format($data['amount'], 2) . '</span><br>
                        <strong>手续费：</strong>¥' . number_format($data['fee'], 2) . '<br>
                        <strong>实际到账：</strong><span style="color: #28a745; font-size: 18px; font-weight: bold;">¥' . number_format($data['actualAmount'], 2) . '</span><br>
                        <strong>到账时间：</strong>' . htmlspecialchars($data['completedAt']) . '<br>
                        <strong>当前余额：</strong><span style="color: #28a745; font-size: 18px; font-weight: bold;">¥' . number_format($data['balance'], 2) . '</span>
                    </td>
                </tr>
            </table>
            <p style="color: #666;">感谢您的使用！</p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center">
                        <a href="' . htmlspecialchars($data['walletUrl']) . '" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 500;">查看我的钱包</a>
                    </td>
                </tr>
            </table>
        ';
        
        $html = self::renderTemplate($template);
        return $this->send($to, '提现到账通知', $html);
    }
}
