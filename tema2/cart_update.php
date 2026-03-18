<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$qty = $_POST['qty'] ?? [];

foreach ($qty as $id => $q) {
    $id = (int)$id;
    $q = (int)$q;
    if (isset($_SESSION['cart'][$id])) {
        $stock = (int)$_SESSION['cart'][$id]['stock'];
        $_SESSION['cart'][$id]['qty'] = max(1, min($q, $stock));
    }
}

header("Location: cart.php");
exit;
