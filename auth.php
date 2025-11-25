<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

// 仅允许 POST 请求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? '');
$password = $input['password'] ?? '';
$ip_address = $_SERVER['REMOTE_ADDR'];

// ================= 安全机制：速率限制 =================
// 设定规则：10分钟内最多允许5次失败尝试
$limit_time = 10; // 分钟
$max_attempts = 5;

$stmt = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND attempt_time > (NOW() - INTERVAL ? MINUTE)");
$stmt->execute([$ip_address, $limit_time]);
$failed_attempts = $stmt->fetchColumn();

if ($failed_attempts >= $max_attempts) {
    echo json_encode([
        'success' => false, 
        'message' => "登录失败次数过多。为了安全起见，请暂停 $limit_time 分钟后再试。"
    ]);
    exit;
}

// ================= 登录验证逻辑 =================
if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => '用户名和密码不能为空']);
    exit;
}

// 查找用户
$stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    
    $pdo->prepare("DELETE FROM login_attempts WHERE ip_address = ?")->execute([$ip_address]);
    echo json_encode(['success' => true, 'redirect' => 'dashboard.php']);
} else {
    // 记录失败尝试
    $stmt = $pdo->prepare("INSERT INTO login_attempts (ip_address) VALUES (?)");
    $stmt->execute([$ip_address]);
    
    echo json_encode([
        'success' => false, 
        'message' => '用户名或密码错误'
    ]);
}
?>
