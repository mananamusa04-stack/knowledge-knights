<?php
session_start();

require_once __DIR__ . '/config.php';

// Escape output
function esc($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

// Redirect if not logged in
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Register a new user
function register_user($name, $email, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return "Email already registered.";
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hash]);
    return true;
}

// Login user
function login_user($email, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        return true;
    }
    return false;
}

// Logout user
function logout_user() {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Fetch projects for user
function get_user_projects($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM garden_projects WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Add a project
function add_project($user_id, $name, $area, $soil, $plants) {
    global $pdo;

    // Determine fertilizer, seeds, water (business logic)
    $fertilizer = match(strtolower($soil)) {
        'sandy' => 'Compost + NPK 10:10:10',
        'loamy' => 'Organic compost or manure',
        'clay'  => 'Lime + compost mix',
        default => 'General NPK 15:15:15',
    };
    $seeds = strtolower($soil) === 'sandy' ? 3 : (strtolower($soil) === 'clay' ? 1 : 2);
    $water = round($area * 5000, 2);

    $stmt = $pdo->prepare("INSERT INTO garden_projects (user_id, name, area_hectares, soil_type, plant_suggestions, recommended_fertilizer, seeds_per_hole, irrigation_flow_lph, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $name, $area, $soil, $plants, $fertilizer, $seeds, $water]);
    return true;
}

// Delete a project (only if owned)
function delete_project($project_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM garden_projects WHERE id = ? AND user_id = ?");
    $stmt->execute([$project_id, $user_id]);
    return $stmt->rowCount() > 0;
}
