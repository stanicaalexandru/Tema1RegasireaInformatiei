<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }
require 'db.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id <= 0) { header("Location: user_products.php"); exit; }

$stmt = $conn->prepare("SELECT id, nume, pret, stoc FROM products WHERE id=?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header("Location: user_products.php"); exit; }

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (!isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id] = [
        'id' => (int)$p['id'],
        'name' => $p['nume'],
        'price' => (float)$p['pret'],
        'qty' => 1,
        'stock' => (int)$p['stoc']
    ];
} else {
    $newQty = $_SESSION['cart'][$product_id]['qty'] + 1;
    $_SESSION['cart'][$product_id]['qty'] = min($newQty, (int)$p['stoc']);
    $_SESSION['cart'][$product_id]['stock'] = (int)$p['stoc'];
    $_SESSION['cart'][$product_id]['price'] = (float)$p['pret'];
}

$back = $_SERVER['HTTP_REFERER'] ?? 'user_products.php';
header("Location: $back");
exit;
