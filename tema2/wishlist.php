<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }
require 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT w.id AS wid, p.*
    FROM wishlist w
    JOIN products p ON p.id = w.product_id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Wishlist</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  <a href="user_products.php">Produse</a>
  <a href="cart.php">Coș</a>
  <a href="logout.php">Logout</a>
</div>

<div class="container">
  <h2>Lista de favorite / Wishlist</h2>

  <?php if ($result->num_rows === 0): ?>
    <p>Nu ai produse în wishlist.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Nume</th><th>Categorie</th><th>Preț</th><th>Acțiuni</th>
      </tr>
      <?php while($p = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($p['nume']) ?></td>
          <td><?= htmlspecialchars($p['categorie']) ?></td>
          <td><?= $p['pret'] ?> lei</td>
          <td>
            <a href="product_details.php?id=<?= $p['id'] ?>">Detalii</a> |
            <a href="cart_add.php?id=<?= $p['id'] ?>">Adaugă în coș</a> |
            <a href="wishlist_remove.php?id=<?= $p['id'] ?>" onclick="return confirm('Ștergi din wishlist?')">Șterge</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
