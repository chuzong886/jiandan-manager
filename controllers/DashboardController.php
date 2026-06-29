<?php
class DashboardController extends Controller {
    public function index() {
        $this->requireAuth();
        
        $user = Auth::user();
        $level = Auth::level();
        
        $data = [
            'user' => $user,
            'level' => $level
        ];
        
        $orderModel = new OrderModel();
        $userModel = new UserModel();
        $transactionModel = new TransactionModel();
        $announcementModel = new AnnouncementModel();
        
        $data['announcements'] = $announcementModel->getActiveAnnouncements(5, $level);
        
        if ($level >= 4) {
            $data['orderStats'] = $orderModel->getStatistics();
            $data['userStats'] = $userModel->getStatistics();
            $data['transactionStats'] = $transactionModel->getStatistics();
            $data['recentOrders'] = $orderModel->getRecentOrders(10);
        } elseif ($level == 3) {
            $data['myOrders'] = $orderModel->getAcceptedOrders($user['id']);
            $data['pendingOrders'] = $orderModel->getPendingOrders();
            $data['orderStats'] = [
                'total' => count($data['myOrders']),
                'pending' => count($data['pendingOrders'])
            ];
        } else {
            $data['myOrders'] = $orderModel->getUserOrders($user['id']);
            $data['orderStats'] = [
                'total' => count($data['myOrders']),
                'pending' => $orderModel->count('user_id = ? AND status = ?', [$user['id'], 'pending']),
                'completed' => $orderModel->count('user_id = ? AND status = ?', [$user['id'], 'completed'])
            ];
        }
        
        $this->view('dashboard/index', $data);
    }
}
