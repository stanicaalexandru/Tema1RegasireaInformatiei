<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

require 'db.php';

// NUMĂR PRODUSE
$rezProduse = $conn->query("SELECT COUNT(*) AS total FROM products");
$totalProduse = $rezProduse->fetch_assoc()['total'];

// NUMĂR COMENZI
$rezComenzi = $conn->query("SELECT COUNT(*) AS total FROM orders");
$totalComenzi = $rezComenzi->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="admin_dashboard.php">🏠 Admin</a>
    <a href="admin_products.php">📦 Administrare produse</a>
    <a href="user_products.php">👀 Vizualizare ca user</a>
    <a href="logout.php">Logout</a>
</div>

<!-- CONȚINUT -->
<div class="container">
    <h2>Bun venit, administrator</h2>

    <!-- STATISTICI -->
    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>📦 Produse</h3>
            <p style="font-size:32px; font-weight:bold;"><?= $totalProduse ?></p>
        </div>

        <div class="dashboard-card">
            <h3>🧾 Comenzi</h3>
            <p style="font-size:32px; font-weight:bold;"><?= $totalComenzi ?></p>
        </div>

    </div>

    <!-- LINK-URI -->
    <div class="dashboard-grid" style="margin-top:30px;">

        <a href="admin_products.php" class="dashboard-card">
            <h3>📦 Administrare produse</h3>
            <p>Adaugă, editează sau șterge produse.</p>
        </a>

        <a href="user_products.php" class="dashboard-card">
            <h3>👀 Vizualizare ca utilizator</h3>
            <p>Vezi magazinul din perspectiva unui client.</p>
        </a>

    </div>
</div>

</body>
</html>
