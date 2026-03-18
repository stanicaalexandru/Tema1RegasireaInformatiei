<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Coș</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  <a href="user_products.php">Produse</a>
  <a href="wishlist.php">Wishlist</a>
  <a href="logout.php">Logout</a>
</div>

<div class="container">
  <h2>Coș de cumpărături</h2>

  <?php if (empty($cart)): ?>
    <p>Coșul este gol.</p>
  <?php else: ?>
    <form method="post" action="cart_update.php">
      <table>
        <tr>
          <th>Produs</th><th>Preț</th><th>Cantitate</th><th>Total linie</th><th>Acțiuni</th>
        </tr>
        <?php foreach ($cart as $id => $item): 
          $line = $item['price'] * $item['qty'];
        ?>
          <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= number_format($item['price'], 2) ?> lei</td>
            <td style="max-width:140px;">
              <input type="number" name="qty[<?= (int)$id ?>]" min="1" max="<?= (int)$item['stock'] ?>" value="<?= (int)$item['qty'] ?>">
              <div style="font-size:12px;color:#666;">stoc: <?= (int)$item['stock'] ?></div>
            </td>
            <td><?= number_format($line, 2) ?> lei</td>
            <td>
              <a href="cart_remove.php?id=<?= (int)$id ?>" onclick="return confirm('Elimini produsul?')">Elimină</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>

      <p><strong>Total:</strong> <?= number_format($total, 2) ?> lei</p>

      <button type="submit">Actualizează coș</button>
      <a href="checkout.php" style="margin-left:10px;">
        <button type="button">Finalizează comanda</button>
      </a>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
