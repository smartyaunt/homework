<?php
session_start();
// 如果已经登录，直接跳到 dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统登录</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <h2>欢迎回来</h2>
                <p>请输入您的账号信息以继续</p>
            </div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label for="username">用户名</label>
                    <input type="text" id="username" name="username" placeholder="Admin" required>
                </div>
                
                <div class="form-group">
                    <label for="password">密码</label>
                    <input type="password" id="password" name="password" placeholder="••••••" required>
                </div>

                <div id="messageBox" class="message-box hidden"></div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="btn-text">登 录</span>
                    <span class="loader hidden"></span>
                </button>
            </form>
            
            <div class="login-footer">
                <p>测试账号: admin / 123456</p>
            </div>
        </div>
    </div>
    <script src="assets/script.js"></script>
</body>
</html>
