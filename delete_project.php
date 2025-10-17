<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");
$id = $_POST['id'] ?? '';
if ($id && file_exists("projects.txt")) {
    $new = "";
    foreach (file("projects.txt") as $line) {
        if (md5(trim($line)) !== $id) $new .= $line;
    }
    file_put_contents("projects.txt", $new);
}
header("Location: home.php");
exit;
