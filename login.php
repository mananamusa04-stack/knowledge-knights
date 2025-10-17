<?php
require_once 'functions.php';

if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        if (login_user($email, $password)) {
            header('Location: home.php');
            exit;
        } else {
            $message = "<div style='background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;'>Invalid credentials.</div>";
        }
    } else {
        $message = "<div style='background:#fff3cd;color:#856404;padding:10px;border-radius:5px;'>Please fill all fields.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Login | Garden App</title>
<style>
body {font-family: Arial, sans-serif; background:#e8f5e9; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
.container {background:#fff; padding:30px; border-radius:10px; box-shadow: 0 0 10px #ccc; width:320px;}
input, button {width:100%; padding:10px; margin:8px 0; border-radius:5px; border:1px solid #ccc; font-size:1rem;}
button {background:#388e3c; color:#fff; border:none; cursor:pointer;}
button:hover {background:#2e7d32;}
a {color:#388e3c; text-decoration:none;}
a:hover {text-decoration:underline;}
</style>
</head>
<body>
<div class="container">
<h2 style="text-align:center;">🌱 Garden Login</h2>
<?= $message ?>
<form method="POST" novalidate>
    <input type="email" name="email" placeholder="Email" required autofocus />
    <input type="password" name="password" placeholder="Password" required />
    <button type="submit">Login</button>
</form>
<p style="text-align:center;">No account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
