<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }
require 'db.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { header("Location: cart.php"); exit; }

$user_id = $_SESSION['user_id'];
$full_name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$delivery_method = trim($_POST['delivery_method'] ?? '');
$card_name   = trim($_POST['card_name'] ?? '');
$card_number = trim($_POST['card_number'] ?? '');
$card_expiry = trim($_POST['card_expiry'] ?? '');
$card_cvv    = trim($_POST['card_cvv'] ?? '');

if ($card_name === '' || $card_number === '' || $card_expiry === '' || $card_cvv === '') {
    header("Location: checkout.php");
    exit;
}


if ($full_name === '' || $phone === '' || $address === '' || $delivery_method === '') {
    header("Location: checkout.php");
    exit;
}

$total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['qty'];

$conn->begin_transaction();

try {
    // Creează comanda
    $stmt = $conn->prepare("INSERT INTO orders (user_id, full_name, phone, address, delivery_method, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssd", $user_id, $full_name, $phone, $address, $delivery_method, $total);
    $stmt->execute();
    $order_id = $conn->insert_id;

    // Pentru fiecare produs: verifică stoc, scade stoc, salvează item
    foreach ($cart as $pid => $item) {
        $pid = (int)$pid;

        $s = $conn->prepare("SELECT nume, pret, stoc FROM products WHERE id=? FOR UPDATE");
        $s->bind_param("i", $pid);
        $s->execute();
        $p = $s->get_result()->fetch_assoc();
        if (!$p) throw new Exception("Produs inexistent.");

        $stock = (int)$p['stoc'];
        $qty = (int)$item['qty'];
        if ($qty > $stock) throw new Exception("Stoc insuficient pentru " . $p['nume']);

        $unit = (float)$p['pret'];
        $line = $unit * $qty;

        $it = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total)
                              VALUES (?, ?, ?, ?, ?, ?)");
        $it->bind_param("iisdid", $order_id, $pid, $p['nume'], $unit, $qty, $line);
        $it->execute();

        $u = $conn->prepare("UPDATE products SET stoc = stoc - ? WHERE id=?");
        $u->bind_param("ii", $qty, $pid);
        $u->execute();
    }

    $conn->commit();

    // golește coșul
    unset($_SESSION['cart']);

    header("Location: orders.php?success=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo "Eroare la plasarea comenzii: " . htmlspecialchars($e->getMessage());
}
