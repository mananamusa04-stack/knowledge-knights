<?php
require_once 'functions.php';

if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');

    if ($name && $email && $password && $password_confirm) {
        if ($password !== $password_confirm) {
            $message = "<div style='background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;'>Passwords do not match.</div>";
        } else {
            $result = register_user($name, $email, $password);
            if ($result === true) {
                header('Location: login.php?registered=1');
                exit;
            } else {
                $message = "<div style='background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;'>$result</div>";
            }
        }
    } else {
        $message = "<div style='background:#fff3cd;color:#856404;padding:10px;border-radius:5px;'>Fill all fields.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Register | Garden App</title>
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
<h2 style="text-align:center;">🌱 Register</h2>
<?= $message ?>
<form method="POST" novalidate>
    <input type="text" name="name" placeholder="Full Name" required autofocus />
    <input type="email" name="email" placeholder="Email" required />
    <input type="password" name="password" placeholder="Password" required />
    <input type="password" name="password_confirm" placeholder="Confirm Password" required />
    <button type="submit">Register</button>
</form>
<p style="text-align:center;">Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
