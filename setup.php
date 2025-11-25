<?php
$host = 'localhost';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS login_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "数据库 'login_system' 检查/创建成功。<br>";

    $pdo->exec("USE login_system");

    $sqlUser = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlUser);
    echo "数据表 'users' 检查/创建成功。<br>";

    $sqlAttempts = "CREATE TABLE IF NOT EXISTS login_attempts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ip_address VARCHAR(45) NOT NULL,
        attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlAttempts);
    echo "数据表 'login_attempts' 检查/创建成功。<br>";

    $stmt = $pdo->prepare("SELECT count(*) FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    if ($stmt->fetchColumn() == 0) {
        $password = password_hash('123456', PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $insert->execute(['admin', $password]);
        echo "<strong>测试用户创建成功! 用户名: admin, 密码: 123456</strong><br>";
    } else {
        echo "测试用户 'admin' 已存在。<br>";
    }

    echo "<hr>初始化完成。请删除此文件或直接访问 index.php";

} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage() . "<br>请检查 db.php 中的配置");
}
?>
