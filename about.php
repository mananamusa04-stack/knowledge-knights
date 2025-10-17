<?php session_start(); if(!isset($_SESSION['user_name'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>About | Garden App</title></head>
<body style="font-family:Arial;background:#f4f7f6;margin:0;">
<header style="background:#2e7d32;color:white;padding:15px;">
    <h1 style="margin:0;">🌻 About Garden Project</h1>
    <nav style="margin-top:10px;">
        <a href="home.php" style="color:white;margin-right:15px;">Home</a>
        <a href="services.php" style="color:white;margin-right:15px;">Services</a>
        <a href="about.php" style="color:white;margin-right:15px;text-decoration:underline;">About</a>
        <a href="logout.php" style="color:white;">Logout</a>
    </nav>
</header>
<main style="padding:20px;max-width:900px;margin:auto;">
<h2>Who We Are 🌱</h2>
<p>Garden Project App helps small-scale farmers plan and manage their gardens efficiently using soil data, area size, and irrigation insights.</p>
<p>We promote sustainable food security and water-smart agriculture using simple digital tools accessible anywhere.</p>
</main>
<footer style="text-align:center;background:#2e7d32;color:white;padding:10px;">© <?=date('Y');?> Garden App</footer>
</body>
</html>
