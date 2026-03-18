<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="user_dashboard.php">🏠 Acasă</a>
    <a href="user_products.php">🛍 Produse</a>
    <a href="wishlist.php">⭐ Wishlist</a>
    <a href="cart.php">🛒 Coș</a>
    <a href="orders.php">📦 Comenzi</a>
    <a href="logout.php">Logout</a>
</div>

<!-- CONȚINUT -->
<div class="container">
    <h2>Bun venit, client</h2>

    <div class="dashboard-grid">

        <a href="user_products.php" class="dashboard-card">
            <h3>🛍 Răsfoire produse</h3>
            <p>Vezi toate produsele și categoriile disponibile.</p>
        </a>

        <a href="wishlist.php" class="dashboard-card">
            <h3>⭐ Wishlist</h3>
            <p>Produsele tale favorite salvate.</p>
        </a>

        <a href="cart.php" class="dashboard-card">
            <h3>🛒 Coș de cumpărături</h3>
            <p>Vezi și finalizează comanda.</p>
        </a>

        <a href="orders.php" class="dashboard-card">
            <h3>📦 Istoric comenzi</h3>
            <p>Comenzile tale anterioare.</p>
        </a>

    </div>
</div>

</body>
</html>
