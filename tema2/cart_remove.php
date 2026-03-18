<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: index.php"); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);

header("Location: cart.php");
exit;
