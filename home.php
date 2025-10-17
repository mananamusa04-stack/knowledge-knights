<?php
require_once 'functions.php';
require_login();

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];
$user_name = $_SESSION['user_name'];

$message = '';
$irrigationResult = '';

// Handle add project
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_project'])) {
        $name = trim($_POST['name'] ?? '');
        $area = floatval($_POST['area'] ?? 0);
        $soil = trim($_POST['soil'] ?? '');
        $plants = trim($_POST['plants'] ?? '');

        if ($name && $area > 0 && $soil && $plants) {
            add_project($user_id, $name, $area, $soil, $plants);
            header('Location: home.php?msg=added');
            exit;
        } else {
            $message = "<div style='background:#fff3cd;color:#856404;padding:10px;border-radius:5px;'>Fill in all fields correctly.</div>";
        }
    }

    // Handle delete project
    if (isset($_POST['delete_id'])) {
        $del_id = intval($_POST['delete_id']);
        if (delete_project($del_id, $user_id)) {
            header('Location: home.php?msg=deleted');
            exit;
        } else {
            $message = "<div style='background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;'>Failed to delete project.</div>";
        }
    }

    // Handle irrigation estimation
    if (isset($_POST['calc_irrigation'])) {
        $area = floatval($_POST['calc_area'] ?? 0);
        $soil = strtolower(trim($_POST['calc_soil'] ?? ''));

        if ($area > 0 && $soil) {
            $irrigation = $area < 1 ? "Drip Irrigation" : ($area < 5 ? "Sprinkler Irrigation" : "Pivot Irrigation");
            $fert = match($soil) {
                "sandy" => "Compost + NPK 10:10:10",
                "loamy" => "Organic compost or manure",
                "clay"  => "Lime + compost mix",
                default => "General NPK 15:15:15"
            };
            $plantsList = match($soil) {
                "sandy" => "Carrots, Groundnuts, Watermelons",
                "loamy" => "Maize, Spinach, Tomatoes",
                "clay"  => "Rice, Sugarcane, Cotton",
                default => "Mixed Crops"
            };

            $irrigationResult = "<div style='background:#e3f2fd;padding:10px;border-radius:5px; margin-top:10px;'>
                <strong>Suggested Irrigation System:</strong> $irrigation<br />
                <strong>Recommended Fertilizer:</strong> $fert<br />
                <strong>Suggested Plants:</strong> $plantsList
            </div>";
        } else {
            $irrigationResult = "<div style='background:#fff3cd;color:#856404;padding:10px;border-radius:5px; margin-top:10px;'>Enter valid area and soil type.</div>";
        }
    }
}

$projects = get_user_projects($user_id);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Dashboard | Garden App</title>
<style>
body {font-family: Arial, sans-serif; background:#e8f5e9; margin:0; padding:0;}
header {background:#2e7d32; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center;}
header h1 {margin:0; font-weight: normal;}
header nav a {color:#fff; margin-left:15px; text-decoration:none; font-weight:600;}
header nav a:hover {text-decoration:underline;}
main {padding:20px; max-width:900px; margin: auto;}
section {background:#fff; padding:20px; border-radius:8px; margin-bottom:20px; box-shadow: 0 2px 5px rgb(0 0 0 / 0.1);}
form input, form button {width: 100%; padding:10px; margin:8px 0; border-radius:5px; border:1px solid #ccc; font-size:1rem;}
form button {background:#388e3c; color:#fff; border:none; cursor:pointer;}
form button:hover {background:#2e7d32;}
table {width: 100%; border-collapse: collapse;}
table, th, td {border: 1px solid #ccc;}
th, td {padding: 10px; text-align: left;}
th {background: #c8e6c9;}
.delete {background:none; border:none; cursor:pointer; font-size:1.2rem;}
.message {margin-bottom: 20px;}
</style>
</head>
<body>

<header>
    <h1>🌱 Garden Project Dashboard</h1>
    <nav>
        <span>Welcome, <?= esc($user_name) ?></span>
        <a href="services.php" style="color:white; margin-right:15px;">Services</a>
        <a href="about.php" style="color:white; margin-right:15px;">About</a>
        <a href="logout.php" style="color:white;">Logout</a>
    </nav>
</header>

<main>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="message" style="background:#d4edda;color:#155724;padding:10px;border-radius:5px;">
            <?= $_GET['msg'] === 'added' ? 'Project added successfully!' : ($_GET['msg'] === 'deleted' ? 'Project deleted successfully!' : '') ?>
        </div>
    <?php endif; ?>

    <?= $message ?>

    <!-- Add Project -->
    <section>
        <h3>➕ Add New Garden Project</h3>
        <form method="POST" novalidate>
            <input type="hidden" name="add_project" value="1" />
            <input type="text" name="name" placeholder="Project Name" required />
            <input type="number" step="0.01" name="area" placeholder="Area (hectares)" min="0.01" required />
            <input type="text" name="soil" placeholder="Soil Type (Sandy, Loamy, Clay)" required />
            <input type="text" name="plants" placeholder="Suggested Plants" required />
            <button type="submit">Add Project</button>
        </form>
    </section>

    <!-- Irrigation Estimator -->
    <section>
        <h3>💧 Irrigation System Estimator</h3>
        <form method="POST" novalidate>
            <input type="hidden" name="calc_irrigation" value="1" />
            <input type="number" step="0.01" name="calc_area" placeholder="Area (hectares)" min="0.01" required />
            <input type="text" name="calc_soil" placeholder="Soil Type (Sandy, Loamy, Clay)" required />
            <button type="submit">Estimate Irrigation</button>
        </form>
        <?= $irrigationResult ?>
    </section>

    <!-- Projects List -->
    <section>
        <h3>📋 Your Garden Projects</h3>
        <?php if (empty($projects)): ?>
            <p>No projects yet. Add one above 🌾</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Area (Ha)</th>
                        <th>Soil</th>
                        <th>Plants</th>
                        <th>Created</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($projects as $p): ?>
                    <tr>
                        <td><?= esc($p['name']) ?></td>
                        <td><?= esc($p['area_hectares']) ?></td>
                        <td><?= esc($p['soil_type']) ?></td>
                        <td><?= esc($p['plant_suggestions']) ?></td>
                        <td><?= esc($p['created_at']) ?></td>
                        <td style="text-align:center;">
                            <form method="POST" onsubmit="return confirm('Delete this project?');" style="margin:0;">
                                <input type="hidden" name="delete_id" value="<?= (int)$p['id'] ?>" />
                                <button type="submit" class="delete" title="Delete Project">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>

<footer style="text-align:center; padding:10px; background:#2e7d32; color:white; margin-top:20px;">
    &copy; <?= date('Y') ?> Garden Project App | Smart Farming 🌍
</footer>

</body>
</html>
