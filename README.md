# 简易 PHP 登录系统

这是一个基于 PHP、MySQL 和原生 JavaScript/CSS 构建的安全登录系统

## 🚀 功能特性

*   **安全性**
    *   **防 SQL 注入**：全程使用 PDO 预处理语句。
    *   **防暴力破解**：同一 IP 连续登录失败 5 次后，暂停登录 10 分钟。
    *   **密码安全**：使用 `password_hash` (BCrypt) 存储加密密码。
*   **用户体验**
    *   **现代化 UI**：响应式设计，半透明卡片风格，支持自定义背景图。
    *   **无刷新交互**：使用 Fetch API (AJAX) 处理登录请求。
    *   **反馈友好**：包含加载动画、错误提示震动效果。
*   **结构清晰**
    *   前后端分离架构（后端返回 JSON）。
    *   代码结构简单，易于扩展。

## 📂 目录结构

```text
homework/
├── assets/
│   ├── images/          # 存放背景图片 (bg.jpg, login.jpg)
│   ├── script.js        # 前端交互逻辑
│   └── style.css        # 样式文件
├── auth.php             # 后端登录验证逻辑
├── dashboard.php        # 登录后主页 (需要 Session)
├── db.php               # 数据库连接配置
├── index.php            # 登录页面
├── logout.php           # 退出登录
├── setup.php            # 数据库初始化脚本 (安装用)
├── figma/               # 任务二：Figma 网页还原项目
│   ├── index.html       # LP 首页
│   ├── style.css        # LP 样式
│   └── script.js        # LP 交互逻辑
└── README.md            # 项目说明
```

## 🛠️ 安装与使用

### 1. 环境要求
*   PHP 7.0+
*   MySQL 5.6+
*   Web 服务器 (Apache/Nginx)

### 2. 配置数据库
1.  确保MySQL 服务已启动。
2.  打开 `db.php` 和 `setup.php`，检查以下配置是否符合你的环境（默认配置如下）：
    ```php
    $host = 'localhost';
    $user = 'root';
    $pass = ''; 
    ```

### 3. 初始化系统
在浏览器中访问初始化脚本：
```
http://localhost/homework/setup.php
```
如果看到 **"测试用户创建成功"** 的提示，说明数据库和表结构已自动创建完成。

> **注意**：初始化完成后，建议删除 `setup.php` 文件以保证安全。

### 4. 登录测试
访问首页进行登录：
```
http://localhost/homework/index.php
```

**默认测试账号：**
*   用户名：`admin`
*   密码：`123456`



# 任务二：Figma 网页还原 (Figma Landing Page)

根据 Figma 设计稿完美还原一个响应式的 Landing Page (LP)。

## 🔗 项目演示
访问地址：
```
http://localhost/homework/figma/index.html
```

