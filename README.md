# 视频剪辑服务平台 - 正式版本

## 系统要求

- PHP >= 7.4
- MySQL >= 5.7
- Nginx 或 Apache 服务器
- PHP扩展：PDO, PDO_MySQL, mbstring, json, session

## 安装步骤

### 1. 上传文件

将所有文件上传到服务器网站根目录。

### 2. 设置目录权限

确保以下目录有写入权限：
```
uploads/          (755或777)
```

### 3. 创建数据库

在宝塔面板或phpMyAdmin中创建一个新的MySQL数据库。

### 4. 运行安装程序

在浏览器中访问：`http://你的域名或IP/setup.php`

按照安装向导填写：
- 数据库配置（主机、端口、数据库名、用户名、密码）
- 站点名称
- 管理员账户（用户名、邮箱、密码）

### 5. 完成安装

安装成功后，系统会自动创建 `config.php` 和 `install.lock` 文件。

访问 `http://你的域名或IP/` 即可进入系统。

## 服务器配置

### Nginx 配置

在Nginx站点配置中添加以下规则：

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/tmp/php-cgi.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}

location ~ /(\.ht|\.git|\.env|config\.php|install\.lock) {
    deny all;
}
```

### Apache 配置

系统已包含 `.htaccess` 文件，确保Apache已启用 `mod_rewrite` 模块。

## 功能说明

### 用户角色

| 等级 | 角色 | 权限 |
|------|------|------|
| 1 | 普通会员 | 发布订单、查看订单、充值、提现 |
| 2 | 高级会员 | 普通会员权限 + 指定剪辑师、优惠价格 |
| 3 | 剪辑师 | 接单、完成订单、提现 |
| 4 | 财务管理 | 财务管理、提现审核 |
| 5 | 总管理 | 所有权限 |

### 主要功能

- **订单管理**：发布、接单、进度跟踪、交付
- **财务管理**：充值、提现、交易记录
- **会员系统**：普通会员、高级会员
- **剪辑师管理**：申请、审核、能力标签
- **优惠券系统**：创建、发放、使用
- **工单系统**：问题反馈、客服支持
- **公告系统**：平台通知发布

## 定时任务

设置以下定时任务（可选）：

```bash
# 每分钟执行一次
* * * * * php /你的网站路径/cron.php
```

## 安全建议

1. 安装完成后删除 `setup.php` 文件（可选，系统会自动锁定）
2. 确保 `config.php` 文件权限为 644
3. 定期备份数据库
4. 使用HTTPS协议

## 技术支持

如有问题，请不要联系开发者。

---

版本：1.0.0
更新日期：2026-02-27
