<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = hash('sha256', $_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username=? AND password=? LIMIT 1');
    $stmt->execute([$username, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        header('Location: ../dashboard.php');
        exit;
    }
    header('Location: ../index.php?error=1');
    exit;
}
?>
