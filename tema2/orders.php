<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }
require 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Istoric comenzi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  <a href="user_products.php">Produse</a>
  <a href="cart.php">Coș</a>
  <a href="wishlist.php">Wishlist</a>
  <a href="logout.php">Logout</a>
</div>

<div class="container">
  <h2>Istoric comenzi</h2>

  <?php if (isset($_GET['success'])): ?>
    <p style="color:green;"><strong>Comanda a fost plasată cu succes.</strong></p>
  <?php endif; ?>

  <?php if ($result->num_rows === 0): ?>
    <p>Nu ai comenzi încă.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>ID</th><th>Data</th><th>Total</th><th>Status</th><th>Acțiuni</th>
      </tr>
      <?php while($o = $result->fetch_assoc()): ?>
        <tr>
          <td>#<?= (int)$o['id'] ?></td>
          <td><?= htmlspecialchars($o['created_at']) ?></td>
          <td><?= number_format((float)$o['total'], 2) ?> lei</td>
          <td><?= htmlspecialchars($o['status']) ?></td>
          <td><a href="order_details.php?id=<?= (int)$o['id'] ?>">Detalii</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
