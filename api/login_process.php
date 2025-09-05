<?php
session_start();
include_once('config.dp.php'); // path ถูกต้อง

if ($_SERVER['REQUEST_METHOD'] !== 'POST') die("Method not allowed");
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) die("CSRF validation failed");

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
if (empty($username) || empty($password)) die("กรอกข้อมูลให้ครบ");

// ตรวจ admin ใน DB
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=? AND role='admin' LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_name'] = $user['username'];
    $_SESSION['role'] = 'admin';
    header("Location: dashboard.php");
    exit;
} else {
    $_SESSION['login_status'] = 'fail';
    header("Location: login.php");
    exit;
}
$stmt->close();