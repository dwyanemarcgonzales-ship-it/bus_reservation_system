<?php 
session_start(); 
if(isset($_SESSION['user_id'])){ 
    header('Location: dashboard.php'); 
    exit; 
}
require_once __DIR__ . '/api_client.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = api_request('auth.php', 'POST', [
        'username' => $_POST['username'] ?? '',
        'password' => $_POST['password'] ?? ''
    ]);
    if (($res['success'] ?? false) && isset($res['user'])) {
        $_SESSION['user_id'] = $res['user']['id'];
        $_SESSION['username'] = $res['user']['username'];
        $_SESSION['name'] = $res['user']['name'];
        header('Location: dashboard.php');
        exit;
    }
    $error = $res['message'] ?? 'Invalid username or password.';
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Bus Reservation Login</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body.login-page {
            min-height: 100vh;
            margin: 0;
            background:
                linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url('assets/loginbackground.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 32px;
            border-radius: 18px;
            width: 340px;
            border: 1px solid rgba(255,255,255,0.25);
            box-shadow: 0 15px 40px rgba(0,0,0,0.35);
            animation: fadeSlideUp 0.8s ease forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes fadeSlideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 6px;
            color: white;
            animation: busBounce 1.5s ease-in-out infinite;
        }

        @keyframes busBounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-6px);
            }
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: rgba(255,255,255,0.85);
        }

        label {
            color: white;
            font-size: 14px;
            font-weight: bold;
        }

        .input {
            width: 100%;
            padding: 12px;
            margin: 7px 0 14px;
            box-sizing: border-box;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.25);
            color: white;
            border-radius: 8px;
            outline: none;
        }

        .input:focus {
            border-color: #00d4ff;
            box-shadow: 0 0 8px rgba(0,212,255,0.6);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 17px;
            cursor: pointer;
            color: white;
            user-select: none;
            font-size: 17px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #007bff, #00d4ff);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,212,255,0.45);
        }

        .alert.error {
            background: rgba(255, 0, 0, 0.18);
            padding: 10px;
            margin-bottom: 14px;
            color: white;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.25);
            text-align: center;
        }
    </style>
</head>

<body class="login-page">

<form class="login-card" method="post">
    <div class="brand">🚌 BusReserve</div>
    <div class="subtitle">Bus reservation system</div>

    <?php if($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>

    <label>Username</label>
    <input class="input" name="username" value="admin" required>

    <label>Password</label>
    <div class="password-wrapper">
        <input id="passwordInput" class="input" type="password" name="password" value="admin123" required>
        <span class="toggle-password" onclick="togglePassword()">👁️</span>
    </div>

    <button class="btn">Login</button>
</form>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById("passwordInput");
        const toggleIcon = document.querySelector(".toggle-password");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.textContent = "🙈";
        } else {
            passwordInput.type = "password";
            toggleIcon.textContent = "👁️";
        }
    }
</script>

</body>
</html>