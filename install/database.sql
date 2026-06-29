-- 订单排单管理系统数据库结构
-- 字符集：utf8mb4
-- 排序规则：utf8mb4_unicode_ci

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 用户表
CREATE TABLE IF NOT EXISTS `{prefix}users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `level` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '1=会员,2=高级会员,3=剪辑师,4=审核财务管理,5=总管理',
    `status` ENUM('active', 'inactive', 'banned') NOT NULL DEFAULT 'active',
    `avatar` VARCHAR(255) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `balance` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `pending_balance` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT '审核中余额',
    `in_progress_balance` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT '进行中冻结金额',
    `premium_expire_at` DATETIME DEFAULT NULL COMMENT '高级会员到期时间',
    `editor_nickname` VARCHAR(100) DEFAULT NULL COMMENT '剪辑师昵称',
    `editor_age` INT DEFAULT NULL COMMENT '剪辑师年龄',
    `editor_introduction` TEXT DEFAULT NULL COMMENT '剪辑师简介',
    `editor_portfolio` VARCHAR(500) DEFAULT NULL COMMENT '作品集链接',
    `last_login` DATETIME DEFAULT NULL,
    `login_ip` VARCHAR(45) DEFAULT NULL,
    `email_verified` TINYINT(1) NOT NULL DEFAULT 0,
    `email_verify_token` VARCHAR(64) DEFAULT NULL,
    `remember_token` VARCHAR(64) DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`),
    UNIQUE KEY `uk_email` (`email`),
    KEY `idx_level` (`level`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户表';

-- 视频类型表
CREATE TABLE IF NOT EXISTS `{prefix}video_types` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `icon` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='视频类型表';

-- 能力表（剪辑能力/服务项目）
CREATE TABLE IF NOT EXISTS `{prefix}abilities` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `video_type_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `estimated_time` INT DEFAULT NULL COMMENT '预计完成时间（小时）',
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_video_type` (`video_type_id`),
    KEY `idx_status` (`status`),
    CONSTRAINT `fk_abilities_video_type` FOREIGN KEY (`video_type_id`) REFERENCES `{prefix}video_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='能力表';

-- 剪辑师能力关联表
CREATE TABLE IF NOT EXISTS `{prefix}editor_abilities` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `editor_id` INT UNSIGNED NOT NULL,
    `ability_id` INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_editor_ability` (`editor_id`, `ability_id`),
    KEY `idx_editor` (`editor_id`),
    KEY `idx_ability` (`ability_id`),
    CONSTRAINT `fk_editor_abilities_editor` FOREIGN KEY (`editor_id`) REFERENCES `{prefix}users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_editor_abilities_ability` FOREIGN KEY (`ability_id`) REFERENCES `{prefix}abilities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='剪辑师能力关联表';

-- 订单表
CREATE TABLE IF NOT EXISTS `{prefix}orders` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_no` VARCHAR(30) NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `editor_id` INT UNSIGNED DEFAULT NULL,
    `video_type_id` INT UNSIGNED NOT NULL,
    `ability_id` INT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `requirements` TEXT DEFAULT NULL COMMENT '详细需求说明',
    `attachments` TEXT DEFAULT NULL COMMENT '附件JSON',
    `status` ENUM('pending', 'accepted', 'in_progress', 'completed', 'cancelled', 'revision') NOT NULL DEFAULT 'pending',
    `priority` ENUM('normal', 'urgent', 'very_urgent') NOT NULL DEFAULT 'normal',
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `quoted_price` DECIMAL(10, 2) DEFAULT NULL COMMENT '剪辑师报价',
    `final_price` DECIMAL(10, 2) DEFAULT NULL COMMENT '最终确认价格',
    `service_fee` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT '服务费',
    `editor_net_income` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT '剪辑师净收入（扣除服务费后）',
    `paid` TINYINT(1) NOT NULL DEFAULT 0,
    `coupon_id` INT UNSIGNED DEFAULT NULL,
    `discount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `start_date` DATE NOT NULL,
    `deadline` DATE NOT NULL COMMENT '最终截止时间',
    `suggested_deadline` DATE DEFAULT NULL COMMENT '建议完成时间',
    `accepted_at` DATETIME DEFAULT NULL COMMENT '接单时间',
    `started_at` DATETIME DEFAULT NULL COMMENT '开始进行时间',
    `completed_at` DATETIME DEFAULT NULL,
    `cancelled_at` DATETIME DEFAULT NULL,
    `cancel_reason` TEXT DEFAULT NULL,
    `revision_reason` TEXT DEFAULT NULL,
    `revision_at` DATETIME DEFAULT NULL,
    `revision_count` INT NOT NULL DEFAULT 0 COMMENT '修改次数',
    `completion_requested_at` DATETIME DEFAULT NULL COMMENT '剪辑师请求完成时间',
    `auto_complete_at` DATETIME DEFAULT NULL COMMENT '自动完成时间',
    `cancel_request_at` DATETIME DEFAULT NULL COMMENT '取消申请时间',
    `cancel_request_by` INT UNSIGNED DEFAULT NULL COMMENT '取消申请人ID',
    `cancel_request_reason` TEXT DEFAULT NULL COMMENT '取消申请原因',
    `has_dispute` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否有异议',
    `dispute_reason` TEXT DEFAULT NULL COMMENT '异议原因',
    `dispute_resolved` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '异议是否已解决',
    `dispute_resolution` TEXT DEFAULT NULL COMMENT '异议处理结果',
    `in_progress_balance` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT '进行中冻结金额',
    `editor_labor_fee` DECIMAL(10, 2) DEFAULT NULL COMMENT '剪辑师劳动费（取消时）',
    `delivery_url` VARCHAR(500) DEFAULT NULL COMMENT '交付链接',
    `delivery_files` TEXT DEFAULT NULL COMMENT '交付文件JSON',
    `progress` TINYINT NOT NULL DEFAULT 0 COMMENT '进度百分比',
    `progress_note` TEXT DEFAULT NULL COMMENT '进度说明',
    `rating` TINYINT UNSIGNED DEFAULT NULL COMMENT '评分1-5',
    `review` TEXT DEFAULT NULL COMMENT '评价内容',
    `reviewed_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_order_no` (`order_no`),
    KEY `idx_user` (`user_id`),
    KEY `idx_editor` (`editor_id`),
    KEY `idx_video_type` (`video_type_id`),
    KEY `idx_status` (`status`),
    KEY `idx_deadline` (`deadline`),
    KEY `idx_start_date` (`start_date`),
    CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `{prefix}users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_orders_editor` FOREIGN KEY (`editor_id`) REFERENCES `{prefix}users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_orders_video_type` FOREIGN KEY (`video_type_id`) REFERENCES `{prefix}video_types` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='订单表';

-- 订单评论/沟通记录表
CREATE TABLE IF NOT EXISTS `{prefix}order_comments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `content` TEXT NOT NULL,
    `type` ENUM('comment', 'revision_request', 'status_change', 'delivery') NOT NULL DEFAULT 'comment',
    `attachments` TEXT DEFAULT NULL COMMENT '附件JSON',
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_order` (`order_id`),
    KEY `idx_user` (`user_id`),
    CONSTRAINT `fk_order_comments_order` FOREIGN KEY (`order_id`) REFERENCES `{prefix}orders` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_order_comments_user` FOREIGN KEY (`user_id`) REFERENCES `{prefix}users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='订单评论表';

-- 优惠券表
CREATE TABLE IF NOT EXISTS `{prefix}coupons` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(50) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `type` ENUM('fixed', 'percent') NOT NULL DEFAULT 'fixed',
    `value` DECIMAL(10, 2) NOT NULL,
    `min_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `max_discount` DECIMAL(10, 2) DEFAULT NULL,
    `usage_limit` INT UNSIGNED DEFAULT NULL,
    `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `user_limit` INT UNSIGNED NOT NULL DEFAULT 1,
    `start_at` DATETIME DEFAULT NULL,
    `expire_at` DATETIME DEFAULT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_code` (`code`),
    KEY `idx_status` (`status`),
    KEY `idx_expire` (`expire_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='优惠券表';

-- 用户优惠券关联表
CREATE TABLE IF NOT EXISTS `{prefix}user_coupons` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `coupon_id` INT UNSIGNED NOT NULL,
    `order_id` INT UNSIGNED DEFAULT NULL,
    `used_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_coupon` (`coupon_id`),
    CONSTRAINT `fk_user_coupons_user` FOREIGN KEY (`user_id`) REFERENCES `{prefix}users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_user_coupons_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `{prefix}coupons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户优惠券关联表';

-- 交易记录表
CREATE TABLE IF NOT EXISTS `{prefix}transactions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `order_id` INT UNSIGNED DEFAULT NULL COMMENT '关联订单ID',
    `type` ENUM('income', 'expense', 'withdraw', 'refund', 'recharge', 'service_fee') NOT NULL,
    `amount` DECIMAL(10, 2) NOT NULL,
    `balance_before` DECIMAL(10, 2) NOT NULL,
    `balance_after` DECIMAL(10, 2) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `payment_method` VARCHAR(50) DEFAULT NULL,
    `payment_no` VARCHAR(100) DEFAULT NULL,
    `status` ENUM('pending', 'completed', 'failed', 'rejected') NOT NULL DEFAULT 'completed',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_order` (`order_id`),
    KEY `idx_type` (`type`),
    KEY `idx_created` (`created_at`),
    CONSTRAINT `fk_transactions_user` FOREIGN KEY (`user_id`) REFERENCES `{prefix}users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='交易记录表';

-- 提现申请表
CREATE TABLE IF NOT EXISTS `{prefix}withdrawals` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10, 2) NOT NULL,
    `bank_name` VARCHAR(100) DEFAULT NULL,
    `bank_account` VARCHAR(50) DEFAULT NULL,
    `bank_holder` VARCHAR(50) DEFAULT NULL,
    `alipay_account` VARCHAR(100) DEFAULT NULL,
    `wechat_account` VARCHAR(100) DEFAULT NULL,
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `approved_at` DATETIME DEFAULT NULL,
    `approved_by` INT UNSIGNED DEFAULT NULL,
    `rejected_at` DATETIME DEFAULT NULL,
    `rejected_by` INT UNSIGNED DEFAULT NULL,
    `reject_reason` VARCHAR(255) DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_status` (`status`),
    CONSTRAINT `fk_withdrawals_user` FOREIGN KEY (`user_id`) REFERENCES `{prefix}users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='提现申请表';

-- 系统设置表
CREATE TABLE IF NOT EXISTS `{prefix}settings` (
    `key` VARCHAR(100) NOT NULL,
    `value` TEXT NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='系统设置表';

-- 操作日志表
CREATE TABLE IF NOT EXISTS `{prefix}logs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `action` VARCHAR(50) NOT NULL,
    `details` TEXT DEFAULT NULL,
    `ip` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(500) DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_action` (`action`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='操作日志表';

-- 密码重置表
CREATE TABLE IF NOT EXISTS `{prefix}password_resets` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(100) NOT NULL,
    `token` VARCHAR(64) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_email` (`email`),
    KEY `idx_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='密码重置表';

-- 登录尝试表（防暴力破解）
CREATE TABLE IF NOT EXISTS `{prefix}login_attempts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `ip` VARCHAR(45) NOT NULL,
    `username` VARCHAR(50) DEFAULT NULL,
    `success` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_ip` (`ip`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='登录尝试表';

-- 公告表
CREATE TABLE IF NOT EXISTS `{prefix}announcements` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL COMMENT '标题',
    `content` TEXT NOT NULL COMMENT '内容',
    `type` ENUM('info', 'warning', 'danger', 'success') NOT NULL DEFAULT 'info' COMMENT '类型',
    `is_pinned` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否置顶',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '是否启用',
    `visible_to` ENUM('all', 'member', 'editor', 'premium') NOT NULL DEFAULT 'all' COMMENT '可见范围: all=所有人, member=会员, editor=剪辑师, premium=高级会员',
    `author_id` INT UNSIGNED NOT NULL COMMENT '作者ID',
    `start_at` DATETIME DEFAULT NULL COMMENT '生效时间',
    `end_at` DATETIME DEFAULT NULL COMMENT '失效时间',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    INDEX `idx_active` (`is_active`),
    INDEX `idx_pinned` (`is_pinned`),
    INDEX `idx_time` (`start_at`, `end_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='公告表';

-- 支付记录表
CREATE TABLE IF NOT EXISTS `{prefix}payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL COMMENT '用户ID',
    `pay_id` VARCHAR(50) NOT NULL COMMENT '商户订单号',
    `order_id` VARCHAR(50) DEFAULT NULL COMMENT '云端订单号',
    `amount` DECIMAL(10, 2) NOT NULL COMMENT '订单金额',
    `really_amount` DECIMAL(10, 2) DEFAULT NULL COMMENT '实际支付金额',
    `pay_type` ENUM('wechat', 'alipay') NOT NULL DEFAULT 'wechat' COMMENT '支付方式: wechat=微信, alipay=支付宝',
    `pay_url` VARCHAR(500) DEFAULT NULL COMMENT '支付二维码URL',
    `status` ENUM('pending', 'completed', 'expired', 'closed') NOT NULL DEFAULT 'pending' COMMENT '状态',
    `paid_at` DATETIME DEFAULT NULL COMMENT '支付时间',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_pay_id` (`pay_id`),
    INDEX `idx_order_id` (`order_id`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='支付记录表';

-- 剪辑师申请表
CREATE TABLE IF NOT EXISTS `{prefix}editor_applications` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL COMMENT '申请人ID',
    `name` VARCHAR(100) NOT NULL COMMENT '姓名',
    `phone` VARCHAR(20) NOT NULL COMMENT '手机号',
    `address` VARCHAR(255) NOT NULL COMMENT '住址',
    `introduction` TEXT NOT NULL COMMENT '自我介绍',
    `portfolio_url` VARCHAR(500) DEFAULT NULL COMMENT '作品链接',
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending' COMMENT '状态',
    `reviewed_by` INT UNSIGNED DEFAULT NULL COMMENT '审核人ID',
    `reviewed_at` DATETIME DEFAULT NULL COMMENT '审核时间',
    `reject_reason` VARCHAR(255) DEFAULT NULL COMMENT '拒绝原因',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='剪辑师申请表';

-- 支付配置表
CREATE TABLE IF NOT EXISTS `{prefix}payment_configs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `pay_type` ENUM('wechat', 'alipay') NOT NULL COMMENT '支付类型',
    `config_key` VARCHAR(100) NOT NULL COMMENT '配置键',
    `config_value` TEXT NOT NULL COMMENT '配置值',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    UNIQUE KEY `uk_pay_type_key` (`pay_type`, `config_key`),
    INDEX `idx_pay_type` (`pay_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='支付配置表';

-- 系统配置表
CREATE TABLE IF NOT EXISTS `{prefix}system_configs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `config_key` VARCHAR(100) NOT NULL COMMENT '配置键',
    `config_value` TEXT DEFAULT NULL COMMENT '配置值',
    `config_type` ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string' COMMENT '配置类型',
    `config_label` VARCHAR(200) NOT NULL COMMENT '配置标签',
    `config_description` TEXT DEFAULT NULL COMMENT '配置说明',
    `is_public` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否公开',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    UNIQUE KEY `idx_config_key` (`config_key`),
    INDEX `idx_public` (`is_public`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统配置表';

-- 插入默认视频类型
INSERT INTO `{prefix}video_types` (`name`, `description`, `sort_order`, `status`, `created_at`) VALUES
('短视频剪辑', '抖音、快手等短视频平台内容剪辑', 1, 'active', NOW()),
('长视频剪辑', 'YouTube、B站等长视频平台内容剪辑', 2, 'active', NOW()),
('宣传片剪辑', '企业宣传片、产品介绍视频剪辑', 3, 'active', NOW()),
('婚礼视频剪辑', '婚礼视频、爱情故事短片剪辑', 4, 'active', NOW()),
('纪录片剪辑', '纪录片、专题片剪辑', 5, 'active', NOW()),
('广告片剪辑', '商业广告、TVC广告剪辑', 6, 'active', NOW()),
('MV剪辑', '音乐MV、舞蹈视频剪辑', 7, 'active', NOW()),
('课程视频剪辑', '在线教育课程视频剪辑', 8, 'active', NOW());

-- 插入默认能力/服务项目
INSERT INTO `{prefix}abilities` (`video_type_id`, `name`, `description`, `price`, `estimated_time`, `status`, `created_at`) VALUES
(1, '基础剪辑', '包含基础剪切、转场、字幕', 50.00, 24, 'active', NOW()),
(1, '精剪', '包含特效、调色、音效', 150.00, 48, 'active', NOW()),
(1, '高级剪辑', '包含完整后期制作', 300.00, 72, 'active', NOW()),
(2, '基础剪辑', '包含基础剪切、转场、字幕', 100.00, 48, 'active', NOW()),
(2, '精剪', '包含特效、调色、音效', 300.00, 96, 'active', NOW()),
(2, '高级剪辑', '包含完整后期制作', 600.00, 168, 'active', NOW()),
(3, '企业宣传片', '标准企业宣传片剪辑', 1000.00, 168, 'active', NOW()),
(3, '产品介绍', '产品展示视频剪辑', 800.00, 120, 'active', NOW()),
(4, '婚礼精剪', '婚礼当天精剪版', 800.00, 168, 'active', NOW()),
(4, '婚礼预告', '婚礼预告短片', 500.00, 72, 'active', NOW()),
(5, '纪录片剪辑', '纪录片完整剪辑', 2000.00, 336, 'active', NOW()),
(6, '广告片剪辑', '商业广告剪辑', 1500.00, 168, 'active', NOW()),
(7, 'MV剪辑', '音乐MV剪辑', 800.00, 120, 'active', NOW()),
(8, '课程剪辑', '在线课程视频剪辑', 200.00, 48, 'active', NOW());

-- 插入默认系统设置
INSERT INTO `{prefix}settings` (`key`, `value`, `created_at`) VALUES
('site_name', '"订单排单管理系统"', NOW()),
('site_description', '"专业的视频剪辑订单管理平台"', NOW()),
('site_keywords', '"视频剪辑,订单管理,排单系统"', NOW()),
('contact_email', '""', NOW()),
('order_expire_days', '30', NOW()),
('max_login_attempts', '5', NOW()),
('login_lockout_minutes', '30', NOW()),
('enable_email_verify', 'false', NOW()),
('enable_captcha', 'true', NOW()),
('smtp_host', '""', NOW()),
('smtp_port', '587', NOW()),
('smtp_user', '""', NOW()),
('smtp_pass', '""', NOW()),
('smtp_from', '""', NOW()),
('smtp_from_name', '"订单排单系统"', NOW());

-- 插入默认系统配置
INSERT INTO `{prefix}system_configs` (`config_key`, `config_value`, `config_type`, `config_label`, `config_description`, `is_public`, `created_at`) VALUES
('service_fee_rate', '0', 'number', '服务费率', '剪辑师完成订单后扣除的服务费比例（0-100之间的数字，表示百分比）', 0, NOW()),
('home_html', '', 'string', '首页自定义内容', '自定义首页HTML代码', 0, NOW());

-- 工单表
CREATE TABLE IF NOT EXISTS `{prefix}tickets` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `ticket_no` VARCHAR(30) NOT NULL COMMENT '工单号',
    `user_id` INT UNSIGNED NOT NULL COMMENT '用户ID',
    `assigned_to` INT UNSIGNED DEFAULT NULL COMMENT '分配给谁',
    `subject` VARCHAR(200) NOT NULL COMMENT '标题',
    `category` VARCHAR(50) NOT NULL DEFAULT 'other' COMMENT '分类',
    `content` TEXT NOT NULL COMMENT '内容',
    `status` ENUM('open', 'in_progress', 'closed') NOT NULL DEFAULT 'open' COMMENT '状态',
    `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium' COMMENT '优先级',
    `closed_at` DATETIME DEFAULT NULL COMMENT '关闭时间',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    INDEX `idx_ticket_no` (`ticket_no`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_assigned` (`assigned_to`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='工单表';

-- 工单回复表
CREATE TABLE IF NOT EXISTS `{prefix}ticket_replies` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `ticket_id` INT UNSIGNED NOT NULL COMMENT '工单ID',
    `user_id` INT UNSIGNED NOT NULL COMMENT '回复用户ID',
    `content` TEXT NOT NULL COMMENT '回复内容',
    `is_internal` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否内部回复',
    `created_at` DATETIME NOT NULL,
    INDEX `idx_ticket` (`ticket_id`),
    INDEX `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='工单回复表';

-- 剪辑师收藏表
CREATE TABLE IF NOT EXISTS `{prefix}editor_favorites` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL COMMENT '用户ID',
    `editor_id` INT UNSIGNED NOT NULL COMMENT '剪辑师ID',
    `created_at` DATETIME NOT NULL,
    UNIQUE KEY `uk_user_editor` (`user_id`, `editor_id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_editor` (`editor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='剪辑师收藏表';

SET FOREIGN_KEY_CHECKS = 1;
