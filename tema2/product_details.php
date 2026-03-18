<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: user_products.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "Produsul nu există.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['nume']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="user_dashboard.php">🏠 Acasă</a>
    <a href="user_products.php">⬅ Înapoi la produse</a>
    <a href="wishlist.php">⭐ Wishlist</a>
    <a href="cart.php">🛒 Coș</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="container">
    <h2><?= htmlspecialchars($product['nume']) ?></h2>

    <?php if (!empty($product['image'])): ?>
        <img
            src="uploads/<?= htmlspecialchars($product['image']) ?>"
            alt="<?= htmlspecialchars($product['nume']) ?>"
            style="max-width:300px; display:block; margin:20px auto; border-radius:10px;"
        >
    <?php endif; ?>

    <p><strong>Preț:</strong> <?= number_format((float)$product['pret'], 2) ?> lei</p>
    <p><strong>Stoc:</strong> <?= (int)$product['stoc'] ?></p>
    <p><strong>Categorie:</strong> <?= htmlspecialchars($product['categorie']) ?></p>

    <hr>

    <p><strong>Descriere:</strong><br>
        <?= nl2br(htmlspecialchars($product['descriere'])) ?>
    </p>

    <?php if (!empty($product['specificatii'])): ?>
        <p><strong>Specificații:</strong><br>
            <?= nl2br(htmlspecialchars($product['specificatii'])) ?>
        </p>
    <?php endif; ?>

    <p><strong>Furnizor:</strong>
        <?= htmlspecialchars($product['furnizor'] ?? 'Nespecificat') ?>
    </p>

    <p><strong>Livrare:</strong>
        <?= htmlspecialchars($product['livrare'] ?? 'Nespecificată') ?>
    </p>

    <?php if (!empty($product['pdf_file'])): ?>
        <p>
            <strong>Document descriptiv:</strong>
            <a href="pdfs/<?= htmlspecialchars($product['pdf_file']) ?>" target="_blank">Deschide PDF</a>
        </p>
    <?php endif; ?>

    <div style="margin-top:20px;">
        <a href="cart_add.php?id=<?= (int)$product['id'] ?>">
            <button type="button">🛒 Adaugă în coș</button>
        </a>

        <a href="wishlist_add.php?id=<?= (int)$product['id'] ?>">
            <button type="button">⭐ Adaugă la favorite</button>
        </a>
    </div>
</div>

</body>
</html>