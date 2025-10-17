<?php session_start(); if(!isset($_SESSION['user_name'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Services | Garden App</title></head>
<body style="font-family:Arial;background:#f4f7f6;margin:0;">
<header style="background:#2e7d32;color:white;padding:15px;">
    <h1 style="margin:0;">🌾 Garden Services</h1>
    <nav style="margin-top:10px;">
        <a href="home.php" style="color:white;margin-right:15px;">Home</a>
        <a href="services.php" style="color:white;margin-right:15px;text-decoration:underline;">Services</a>
        <a href="about.php" style="color:white;margin-right:15px;">About</a>
        <a href="logout.php" style="color:white;">Logout</a>
    </nav>
</header>
<main style="padding:20px;max-width:900px;margin:auto;">
<h2>Our Services 🌿</h2>
<ul style="line-height:1.8;">
<li>Smart Irrigation Estimation</li>
<li>Soil Type and Fertilizer Recommendations</li>
<li>Seed Density and Crop Suggestions</li>
<li>Project Management Dashboard</li>
<li>Farm Efficiency Insights</li>
</ul>
</main>
<footer style="text-align:center;background:#2e7d32;color:white;padding:10px;">© <?=date('Y');?> Garden App</footer>
</body>
</html>
