<?php
require_once __DIR__.'/config.php';
$d = input_data();
$username = trim($d['username'] ?? '');
$password = $d['password'] ?? '';
if ($username === '' || $password === '') json_response(["success"=>false,"message"=>"Username and password are required"],400);
$stmt = $pdo->prepare("SELECT id,name,username,role FROM users WHERE username=? AND password=? LIMIT 1");
$stmt->execute([$username, sha256_password($password)]);
$user = $stmt->fetch();
if (!$user) json_response(["success"=>false,"message"=>"Invalid username or password"],401);
json_response(["success"=>true,"user"=>$user]);
?>