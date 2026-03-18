<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }
require 'db.php';

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id <= 0) { header("Location: orders.php"); exit; }

$os = $conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$os->bind_param("ii", $order_id, $user_id);
$os->execute();
$order = $os->get_result()->fetch_assoc();
if (!$order) { echo "Comandă inexistentă."; exit; }

$is = $conn->prepare("SELECT * FROM order_items WHERE order_id=? ORDER BY id");
$is->bind_param("i", $order_id);
$is->execute();
$items = $is->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Detalii comandă</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
  <a href="orders.php">⬅ Înapoi la comenzi</a>
  <a href="logout.php">Logout</a>
</div>

<div class="container">
  <h2>Comanda #<?= (int)$order['id'] ?></h2>
  <p><strong>Data:</strong> <?= htmlspecialchars($order['created_at']) ?></p>
  <p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>
  <p><strong>Livrare:</strong> <?= htmlspecialchars($order['delivery_method']) ?></p>
  <p><strong>Adresă:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>

  <h3>Produse</h3>
  <table>
    <tr><th>Produs</th><th>Preț</th><th>Cantitate</th><th>Total</th></tr>
    <?php while($it = $items->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($it['product_name']) ?></td>
        <td><?= number_format((float)$it['unit_price'], 2) ?> lei</td>
        <td><?= (int)$it['quantity'] ?></td>
        <td><?= number_format((float)$it['line_total'], 2) ?> lei</td>
      </tr>
    <?php endwhile; ?>
  </table>

  <p><strong>Total comandă:</strong> <?= number_format((float)$order['total'], 2) ?> lei</p>
</div>
</body>
</html>
