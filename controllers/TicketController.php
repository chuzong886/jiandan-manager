<?php
class TicketController extends Controller {
    private $ticketModel;
    private $userModel;
    
    public function __construct() {
        $this->ticketModel = new TicketModel();
        $this->userModel = new UserModel();
    }
    
    public function index() {
        $this->requireAuth();
        
        $userId = Auth::id();
        $userLevel = Auth::level();
        $page = max(1, intval($_GET['page'] ?? 1));
        $status = $_GET['status'] ?? '';
        
        if ($userLevel >= 4) {
            $result = $this->ticketModel->getAllTickets($page, 20, $status);
        } elseif ($userLevel == 3) {
            $result = $this->ticketModel->getAssignedTickets($userId, $page, 20);
        } else {
            $result = $this->ticketModel->getUserTickets($userId, $page, 20);
        }
        
        $this->view('tickets/index', [
            'tickets' => $result['data'],
            'page' => $result['page'],
            'lastPage' => $result['last_page'],
            'total' => $result['total'],
            'status' => $status,
            'userLevel' => $userLevel
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        
        $this->view('tickets/create');
    }
    
    public function store() {
        $this->requireAuth();
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'subject' => 'required|min:3|max:200',
            'category' => 'required',
            'priority' => 'required',
            'content' => 'required|min:10'
        ]);
        
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/tickets/create');
        }
        
        $ticketData = [
            'ticket_no' => $this->generateTicketNo(),
            'user_id' => Auth::id(),
            'subject' => $_POST['subject'],
            'category' => $_POST['category'],
            'priority' => $_POST['priority'],
            'content' => $_POST['content'],
            'status' => 'open',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $ticketId = $this->ticketModel->create($ticketData);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'ticket_create', "创建工单 #{$ticketId}");
        
        Session::flash('success', '工单创建成功');
        redirect('/tickets/' . $ticketId);
    }
    
    public function show($id) {
        $this->requireAuth();
        
        $ticket = $this->ticketModel->getTicketWithDetails($id);
        
        if (!$ticket) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        
        $userId = Auth::id();
        $userLevel = Auth::level();
        
        if ($ticket['user_id'] != $userId && $ticket['assigned_to'] != $userId && $userLevel < 4) {
            http_response_code(403);
            View::render('errors/403');
            return;
        }
        
        $replies = $this->ticketModel->getTicketReplies($id, $userId, $userLevel);
        
        $editors = [];
        if ($userLevel >= 3) {
            $editors = $this->userModel->where('level >= 3 AND status = ?', ['active'], 'username ASC');
        }
        
        $this->view('tickets/show', [
            'ticket' => $ticket,
            'replies' => $replies,
            'userLevel' => $userLevel,
            'userId' => $userId,
            'editors' => $editors
        ]);
    }
    
    public function reply($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            json_response(['success' => false, 'message' => '工单不存在']);
            return;
        }
        
        $userId = Auth::id();
        $userLevel = Auth::level();
        
        if ($ticket['user_id'] != $userId && $ticket['assigned_to'] != $userId && $userLevel < 4) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        $content = trim($_POST['content'] ?? '');
        if (empty($content)) {
            json_response(['success' => false, 'message' => '请输入回复内容']);
            return;
        }
        
        $isInternal = isset($_POST['is_internal']) && $_POST['is_internal'] == '1';
        
        if ($isInternal && $userLevel < 3) {
            json_response(['success' => false, 'message' => '无权发送内部回复']);
            return;
        }
        
        $this->ticketModel->addReply($id, $userId, $content, $isInternal);
        
        if ($ticket['status'] == 'closed') {
            $this->ticketModel->reopenTicket($id);
        }
        
        $logModel = new LogModel();
        $logModel->log($userId, 'ticket_reply', "回复工单 #{$id}");
        
        $mailer = new Mailer();
        $userModel = new UserModel();
        
        if (!$isInternal) {
            if ($userId == $ticket['user_id'] && $ticket['assigned_to']) {
                $assignedUser = $userModel->find($ticket['assigned_to']);
                if ($assignedUser && !empty($assignedUser['email'])) {
                    $replier = $userModel->find($userId);
                    $mailer->sendTicketReply($assignedUser['email'], [
                        'ticketNo' => $ticket['ticket_no'],
                        'subject' => $ticket['subject'],
                        'replier' => $replier['username'],
                        'replyTime' => date('Y-m-d H:i:s'),
                        'content' => $content,
                        'ticketUrl' => url('/tickets/' . $id)
                    ]);
                }
            } elseif ($userId != $ticket['user_id']) {
                $ticketUser = $userModel->find($ticket['user_id']);
                if ($ticketUser && !empty($ticketUser['email'])) {
                    $replier = $userModel->find($userId);
                    $mailer->sendTicketReply($ticketUser['email'], [
                        'ticketNo' => $ticket['ticket_no'],
                        'subject' => $ticket['subject'],
                        'replier' => $replier['username'],
                        'replyTime' => date('Y-m-d H:i:s'),
                        'content' => $content,
                        'ticketUrl' => url('/tickets/' . $id)
                    ]);
                }
            }
        }
        
        json_response(['success' => true, 'message' => '回复成功']);
    }
    
    public function assign($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            json_response(['success' => false, 'message' => '工单不存在']);
            return;
        }
        
        if (Auth::level() < 3) {
            json_response(['success' => false, 'message' => '权限不足']);
            return;
        }
        
        $assignedTo = (int)($_POST['assigned_to'] ?? 0);
        
        if ($assignedTo > 0) {
            $user = $this->userModel->find($assignedTo);
            if (!$user || $user['level'] < 3) {
                json_response(['success' => false, 'message' => '指定的处理人不存在或权限不足']);
                return;
            }
        }
        
        $this->ticketModel->assignTicket($id, $assignedTo);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'ticket_assign', "分配工单 #{$id}");
        
        if ($assignedTo > 0) {
            $mailer = new Mailer();
            $assignedUser = $this->userModel->find($assignedTo);
            if ($assignedUser && !empty($assignedUser['email'])) {
                $categoryLabels = [
                    'account' => '账户问题',
                    'payment' => '支付问题',
                    'order' => '订单问题',
                    'technical' => '技术支持',
                    'other' => '其他'
                ];
                $priorityLabels = ['low' => '低', 'medium' => '中', 'high' => '高', 'urgent' => '紧急'];
                $creator = $this->userModel->find($ticket['user_id']);
                $mailer->sendTicketAssigned($assignedUser['email'], [
                    'ticketNo' => $ticket['ticket_no'],
                    'subject' => $ticket['subject'],
                    'category' => $categoryLabels[$ticket['category']] ?? $ticket['category'],
                    'priority' => $priorityLabels[$ticket['priority']] ?? $ticket['priority'],
                    'creator' => $creator['username'],
                    'createdAt' => $ticket['created_at'],
                    'content' => $ticket['content'],
                    'ticketUrl' => url('/tickets/' . $id)
                ]);
            }
        }
        
        json_response(['success' => true, 'message' => '分配成功']);
    }
    
    public function close($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            json_response(['success' => false, 'message' => '工单不存在']);
            return;
        }
        
        $userId = Auth::id();
        $userLevel = Auth::level();
        
        if ($ticket['user_id'] != $userId && $ticket['assigned_to'] != $userId && $userLevel < 4) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        $this->ticketModel->closeTicket($id);
        
        $logModel = new LogModel();
        $logModel->log($userId, 'ticket_close', "关闭工单 #{$id}");
        
        json_response(['success' => true, 'message' => '工单已关闭']);
    }
    
    public function reopen($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            json_response(['success' => false, 'message' => '工单不存在']);
            return;
        }
        
        $userId = Auth::id();
        $userLevel = Auth::level();
        
        if ($ticket['user_id'] != $userId && $ticket['assigned_to'] != $userId && $userLevel < 4) {
            json_response(['success' => false, 'message' => '无权操作']);
            return;
        }
        
        $this->ticketModel->reopenTicket($id);
        
        $logModel = new LogModel();
        $logModel->log($userId, 'ticket_reopen', "重新打开工单 #{$id}");
        
        json_response(['success' => true, 'message' => '工单已重新打开']);
    }
    
    public function delete($id) {
        $this->requireAuth();
        $this->validateCsrf();
        
        if (!is_ajax()) {
            http_response_code(400);
            return;
        }
        
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            json_response(['success' => false, 'message' => '工单不存在']);
            return;
        }
        
        if (Auth::level() < 4) {
            json_response(['success' => false, 'message' => '权限不足']);
            return;
        }
        
        $this->ticketModel->delete($id);
        
        $logModel = new LogModel();
        $logModel->log(Auth::id(), 'ticket_delete', "删除工单 #{$id}");
        
        json_response(['success' => true, 'message' => '工单已删除']);
    }
    
    private function generateTicketNo() {
        return 'TKT' . date('YmdHis') . rand(1000, 9999);
    }
}