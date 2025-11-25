<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="dashboard-body">
    <div class="container dashboard-container">
        <div class="card">
            <h1>欢迎回来, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>你已经成功登录系统。</p>
            <a href="logout.php" class="btn btn-danger">退出登录</a>
        </div>
    </div>
</body>
</html>
