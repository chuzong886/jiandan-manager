<?php
$title = '日历视图';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-calendar3 me-2"></i>日历视图</h4>
    <a href="<?= url('/orders/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>发布订单
    </a>
</div>

<div class="row">
    <div class="col-lg-9 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-outline-secondary btn-sm me-2" id="prevMonth">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <span id="currentMonth" class="fw-bold"></span>
                    <button class="btn btn-outline-secondary btn-sm ms-2" id="nextMonth">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
                <div>
                    <button class="btn btn-outline-primary btn-sm" id="todayBtn">今天</button>
                </div>
            </div>
            <div class="card-body p-2">
                <table class="table table-bordered mb-0" id="calendarTable">
                    <thead>
                        <tr class="text-center">
                            <th class="py-2 text-muted">日</th>
                            <th class="py-2 text-muted">一</th>
                            <th class="py-2 text-muted">二</th>
                            <th class="py-2 text-muted">三</th>
                            <th class="py-2 text-muted">四</th>
                            <th class="py-2 text-muted">五</th>
                            <th class="py-2 text-muted">六</th>
                        </tr>
                    </thead>
                    <tbody id="calendarBody"></tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 mb-4">
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-palette me-2"></i>状态图例</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge" style="background-color: #ffc107; color: #212529;">待接单</span>
                    <span class="badge" style="background-color: #17a2b8;">已接单</span>
                    <span class="badge" style="background-color: #007bff;">进行中</span>
                    <span class="badge" style="background-color: #28a745;">已完成</span>
                    <span class="badge" style="background-color: #dc3545;">已取消</span>
                    <span class="badge" style="background-color: #6c757d;">修改中</span>
                </div>
            </div>
        </div>
        
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>截止提醒</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center py-2">
                        <span class="badge bg-danger me-2">紧急</span>
                        <small>今天截止</small>
                    </li>
                    <li class="list-group-item d-flex align-items-center py-2">
                        <span class="badge bg-warning text-dark me-2">临近</span>
                        <small>3天内截止</small>
                    </li>
                    <li class="list-group-item d-flex align-items-center py-2">
                        <span class="badge bg-success me-2">正常</span>
                        <small>3天后截止</small>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-list-ul me-2"></i>近期订单</h6>
            </div>
            <div class="card-body p-0" style="max-height: 300px; overflow-y: auto;">
                <ul class="list-group list-group-flush" id="upcomingList">
                    <?php if (!empty($upcomingOrders)): ?>
                        <?php foreach ($upcomingOrders as $order): ?>
                        <li class="list-group-item py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="<?= url('/orders/' . $order['id']) ?>" class="text-decoration-none">
                                        <strong>#<?= $order['id'] ?></strong> 
                                        <small><?= escape(truncate($order['title'], 12)) ?></small>
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                        截止: <?= format_date($order['deadline']) ?>
                                    </small>
                                </div>
                                <?php
                                $daysLeft = ceil((strtotime($order['deadline']) - time()) / 86400);
                                $badgeClass = 'bg-success';
                                if ($daysLeft <= 0) $badgeClass = 'bg-danger';
                                elseif ($daysLeft <= 3) $badgeClass = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?php if ($daysLeft <= 0): ?>
                                        过期
                                    <?php elseif ($daysLeft == 1): ?>
                                        明天
                                    <?php else: ?>
                                        <?= $daysLeft ?>天
                                    <?php endif; ?>
                                </span>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center text-muted py-3">暂无近期订单</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dayModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dayModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="dayModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">关闭</button>
                <a href="#" class="btn btn-primary" id="addOrderBtn">发布订单</a>
            </div>
        </div>
    </div>
</div>

<style>
.calendar-cell {
    height: 100px;
    vertical-align: top;
    position: relative;
    cursor: pointer;
}
.calendar-cell:hover {
    background-color: #f8f9fa;
}
.calendar-cell .day-number {
    font-size: 14px;
    font-weight: 500;
    padding: 4px 8px;
}
.calendar-cell.today {
    background-color: #e7f1ff;
}
.calendar-cell.today .day-number {
    background-color: #007bff;
    color: white;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.calendar-cell.other-month {
    background-color: #f8f9fa;
}
.calendar-cell.other-month .day-number {
    color: #adb5bd;
}
.order-item {
    font-size: 11px;
    padding: 2px 4px;
    margin-bottom: 2px;
    border-radius: 3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    cursor: pointer;
}
.order-item:hover {
    opacity: 0.8;
}
.order-pending { background-color: #ffc107; color: #212529; }
.order-accepted { background-color: #17a2b8; color: #fff; }
.order-in_progress { background-color: #007bff; color: #fff; }
.order-completed { background-color: #28a745; color: #fff; }
.order-cancelled { background-color: #dc3545; color: #fff; }
.order-revision { background-color: #6c757d; color: #fff; }
.more-link {
    font-size: 10px;
    color: #6c757d;
    cursor: pointer;
}
.more-link:hover {
    color: #007bff;
}
</style>

<script>
(function() {
    var orders = <?= $orders ?>;
    var currentDate = new Date();
    var today = new Date();
    today.setHours(0, 0, 0, 0);
    
    var monthNames = ['1月', '2月', '3月', '4月', '5月', '6月', 
                       '7月', '8月', '9月', '10月', '11月', '12月'];
    
    function getOrdersForDate(dateStr) {
        return orders.filter(function(order) {
            var start = order.start_date;
            var end = order.deadline;
            return dateStr >= start && dateStr <= end;
        });
    }
    
    function renderCalendar() {
        var year = currentDate.getFullYear();
        var month = currentDate.getMonth();
        
        document.getElementById('currentMonth').textContent = year + '年 ' + monthNames[month];
        
        var firstDay = new Date(year, month, 1);
        var lastDay = new Date(year, month + 1, 0);
        var startDay = firstDay.getDay();
        var daysInMonth = lastDay.getDate();
        
        var prevMonthLastDay = new Date(year, month, 0).getDate();
        
        var tbody = document.getElementById('calendarBody');
        tbody.innerHTML = '';
        
        var date = 1;
        var nextMonthDate = 1;
        
        for (var week = 0; week < 6; week++) {
            var tr = document.createElement('tr');
            
            for (var day = 0; day < 7; day++) {
                var td = document.createElement('td');
                td.className = 'calendar-cell';
                
                var cellDate, cellMonth, cellYear;
                var isOtherMonth = false;
                
                if (week === 0 && day < startDay) {
                    cellDate = prevMonthLastDay - startDay + day + 1;
                    cellMonth = month === 0 ? 11 : month - 1;
                    cellYear = month === 0 ? year - 1 : year;
                    isOtherMonth = true;
                } else if (date > daysInMonth) {
                    cellDate = nextMonthDate++;
                    cellMonth = month === 11 ? 0 : month + 1;
                    cellYear = month === 11 ? year + 1 : year;
                    isOtherMonth = true;
                } else {
                    cellDate = date++;
                    cellMonth = month;
                    cellYear = year;
                }
                
                if (isOtherMonth) {
                    td.classList.add('other-month');
                }
                
                var dateStr = cellYear + '-' + 
                    String(cellMonth + 1).padStart(2, '0') + '-' + 
                    String(cellDate).padStart(2, '0');
                
                var cellDateObj = new Date(cellYear, cellMonth, cellDate);
                cellDateObj.setHours(0, 0, 0, 0);
                
                if (cellDateObj.getTime() === today.getTime()) {
                    td.classList.add('today');
                }
                
                td.dataset.date = dateStr;
                
                var dayNum = document.createElement('div');
                dayNum.className = 'day-number';
                dayNum.textContent = cellDate;
                td.appendChild(dayNum);
                
                if (!isOtherMonth) {
                    var dayOrders = getOrdersForDate(dateStr);
                    var maxShow = 3;
                    
                    for (var i = 0; i < Math.min(dayOrders.length, maxShow); i++) {
                        var order = dayOrders[i];
                        var div = document.createElement('div');
                        div.className = 'order-item order-' + order.status;
                        div.textContent = '#' + order.id + ' ' + order.title;
                        div.onclick = function(e) {
                            e.stopPropagation();
                            window.location.href = '<?= url("/orders/") ?>' + order.id;
                        };
                        td.appendChild(div);
                    }
                    
                    if (dayOrders.length > maxShow) {
                        var more = document.createElement('div');
                        more.className = 'more-link';
                        more.textContent = '还有 ' + (dayOrders.length - maxShow) + ' 个订单...';
                        more.onclick = function(e) {
                            e.stopPropagation();
                            showDayModal(dateStr, dayOrders);
                        };
                        td.appendChild(more);
                    }
                }
                
                td.onclick = function() {
                    var d = this.dataset.date;
                    var o = getOrdersForDate(d);
                    showDayModal(d, o);
                };
                
                tr.appendChild(td);
            }
            
            tbody.appendChild(tr);
            
            if (date > daysInMonth && week >= 4) {
                break;
            }
        }
    }
    
    function showDayModal(dateStr, dayOrders) {
        var modal = new bootstrap.Modal(document.getElementById('dayModal'));
        var title = document.getElementById('dayModalTitle');
        var body = document.getElementById('dayModalBody');
        var addBtn = document.getElementById('addOrderBtn');
        
        var parts = dateStr.split('-');
        title.textContent = parts[0] + '年' + parseInt(parts[1]) + '月' + parseInt(parts[2]) + '日';
        
        if (dayOrders.length === 0) {
            body.innerHTML = '<p class="text-muted text-center py-3">当天暂无订单</p>';
        } else {
            var html = '<div class="list-group">';
            dayOrders.forEach(function(order) {
                var statusLabels = {
                    'pending': '待接单',
                    'accepted': '已接单',
                    'in_progress': '进行中',
                    'completed': '已完成',
                    'cancelled': '已取消',
                    'revision': '修改中'
                };
                html += '<a href="<?= url("/orders/") ?>' + order.id + '" class="list-group-item list-group-item-action">';
                html += '<div class="d-flex justify-content-between align-items-center">';
                html += '<div>';
                html += '<strong>#' + order.id + '</strong> ' + escapeHtml(order.title);
                html += '<br><small class="text-muted">截止: ' + order.deadline + '</small>';
                html += '</div>';
                html += '<span class="badge order-' + order.status + '">' + (statusLabels[order.status] || order.status) + '</span>';
                html += '</div>';
                html += '</a>';
            });
            html += '</div>';
            body.innerHTML = html;
        }
        
        addBtn.href = '<?= url("/orders/create?date=") ?>' + dateStr;
        modal.show();
    }
    
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    document.getElementById('prevMonth').onclick = function() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    };
    
    document.getElementById('nextMonth').onclick = function() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    };
    
    document.getElementById('todayBtn').onclick = function() {
        currentDate = new Date();
        renderCalendar();
    };
    
    renderCalendar();
})();
</script>
