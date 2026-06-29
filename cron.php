<?php
define('CRON_MODE', true);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/models/OrderModel.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/TransactionModel.php';
require_once __DIR__ . '/models/OrderCommentModel.php';
require_once __DIR__ . '/models/LogModel.php';

function cron_log($message) {
    $timestamp = date('Y-m-d H:i:s');
    echo "[{$timestamp}] {$message}\n";
}

cron_log("开始执行定时任务...");

try {
    $orderModel = new OrderModel();
    $userModel = new UserModel();
    $transactionModel = new TransactionModel();
    $commentModel = new OrderCommentModel();
    $logModel = new LogModel();
    
    cron_log("处理自动确认订单...");
    $autoCompleteOrders = $orderModel->getAutoCompleteOrders();
    cron_log("找到 " . count($autoCompleteOrders) . " 个需要自动确认的订单");
    
    foreach ($autoCompleteOrders as $order) {
        cron_log("处理订单 #{$order['id']} - {$order['order_no']}");
        
        $finalPrice = $order['final_price'] ?? $order['quoted_price'] ?? $order['price'];
        
        $orderModel->confirmCompletion($order['id']);
        cron_log("订单状态已更新为已完成");
        
        if ($order['editor_id'] && $finalPrice > 0) {
            $userModel->transferInProgressToEditor($order['user_id'], $order['editor_id'], $finalPrice);
            cron_log("已将 ¥{$finalPrice} 从顾客 #{$order['user_id']} 转移给剪辑师 #{$order['editor_id']}");
            
            $transactionModel->create([
                'user_id' => $order['editor_id'],
                'order_id' => $order['id'],
                'type' => 'income',
                'amount' => $finalPrice,
                'balance_before' => 0,
                'balance_after' => 0,
                'description' => "订单 #{$order['id']} 自动确认收入",
                'status' => 'completed',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $commentModel->addComment($order['id'], 0, '订单24小时自动确认完成', 'system');
        cron_log("订单 #{$order['id']} 自动确认完成");
    }
    
    cron_log("处理取消申请超时订单...");
    $db = Database::getInstance();
    $cancelTimeoutOrders = $db->fetchAll(
        "SELECT * FROM {prefix}orders 
         WHERE cancel_request_at IS NOT NULL 
         AND has_dispute = 0
         AND cancel_request_at <= ?",
        [date('Y-m-d H:i:s', strtotime('-72 hours'))]
    );
    
    cron_log("找到 " . count($cancelTimeoutOrders) . " 个取消申请超时的订单");
    
    foreach ($cancelTimeoutOrders as $order) {
        cron_log("处理取消申请超时订单 #{$order['id']}");
        
        $laborFee = $orderModel->calculateLaborFee($order);
        
        $orderModel->update($order['id'], [
            'status' => 'cancelled',
            'cancelled_at' => date('Y-m-d H:i:s'),
            'editor_labor_fee' => $laborFee,
            'cancel_reason' => '取消申请72小时无响应，自动取消',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        if ($laborFee > 0 && $order['editor_id']) {
            $userModel->transferInProgressToEditor($order['user_id'], $order['editor_id'], $laborFee);
            cron_log("已支付剪辑师劳动费 ¥{$laborFee}");
        }
        
        $commentModel->addComment($order['id'], 0, '取消申请72小时无响应，订单自动取消', 'system');
        cron_log("订单 #{$order['id']} 已自动取消");
    }
    
    cron_log("清理过期会话...");
    $sessionFiles = glob(session_save_path() . '/sess_*');
    $now = time();
    $expiredCount = 0;
    foreach ($sessionFiles as $file) {
        if (filemtime($file) < $now - 86400) {
            @unlink($file);
            $expiredCount++;
        }
    }
    cron_log("清理了 {$expiredCount} 个过期会话文件");
    
    cron_log("定时任务执行完成");
    
} catch (Exception $e) {
    cron_log("错误: " . $e->getMessage());
    exit(1);
}
