<?php
require_once 'db.php';
function countRows($conn, $table) {
    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");
    return $result ? (int)$result->fetch_assoc()['total'] : 0;
}
$crops = countRows($conn, 'crops');
$fertilizers = countRows($conn, 'fertilizers');
$irrigation = countRows($conn, 'irrigation');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Smart Farming | Dashboard</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar"><div class="brand">🌱 Smart Farming</div><nav><a class="active" href="index.php">Dashboard</a><a href="crops.php">Crops</a><a href="fertilizers.php">Fertilizers</a><a href="irrigation.php">Irrigation</a></nav></header>
<main class="container">
<section class="hero"><div><p class="eyebrow">SMART FARMING DATABASE MANAGEMENT SYSTEM</p><h1>Manage your farm in one place.</h1><p>Organize crop details, fertilizer usage and irrigation records with a simple digital system.</p><a class="button" href="crops.php">Manage Crops</a></div><div class="hero-icon">🌾</div></section>
<h2>Farm overview</h2><section class="stats">
<div class="stat-card"><span>🌿</span><p>Total Crops</p><strong><?= $crops ?></strong></div>
<div class="stat-card"><span>🧪</span><p>Fertilizer Records</p><strong><?= $fertilizers ?></strong></div>
<div class="stat-card"><span>💧</span><p>Irrigation Records</p><strong><?= $irrigation ?></strong></div>
</section>
<section class="info-panel"><h2>About this project</h2><p>This DBMS project replaces scattered manual farm records with a centralized database. Farmers can add, view, edit and delete crop, fertilizer and irrigation information.</p><div class="feature-grid"><div><b>Crop records</b><small>Crop name, season, area and planting date.</small></div><div><b>Fertilizer records</b><small>Fertilizer type, quantity and application date.</small></div><div><b>Irrigation records</b><small>Water quantity, irrigation date and crop.</small></div></div></section>
<footer>Smart Farming DBMS · Academic project</footer>
</main></body></html>