<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { header("Location: cart.php"); exit; }

$total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['qty'];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
  <a href="cart.php">⬅ Înapoi la coș</a>
  <a href="logout.php">Logout</a>
</div>

<div class="container" style="max-width:700px;">
  <h2>Finalizare comandă</h2>
  <p><strong>Total de plată:</strong> <?= number_format($total, 2) ?> lei</p>

  <form method="post" action="place_order.php">
    <label>Nume complet</label>
    <input type="text" name="full_name" required>

    <label>Telefon</label>
    <input type="text" name="phone" required>

    <label>Adresă livrare</label>
    <textarea name="address" required></textarea>

    <label>Metodă livrare</label>
    <input type="text" name="delivery_method" value="Curier" required>
    <h3>Date de plată (simulare)</h3>

<label>Nume titular card</label>
<input type="text" name="card_name" placeholder="Ion Popescu" required>

<label>Număr card</label>
<input type="text" name="card_number" placeholder="1234 5678 9012 3456" required>

<div style="display:flex; gap:10px;">
    <div style="flex:1;">
        <label>Expiră la</label>
        <input type="text" name="card_expiry" placeholder="MM/YY" required>
    </div>
    <div style="flex:1;">
        <label>CVV</label>
        <input type="text" name="card_cvv" placeholder="123" required>
    </div>
</div>


    <input type="submit" value="Plasează comanda">
  </form>
</div>
</body>
</html>
