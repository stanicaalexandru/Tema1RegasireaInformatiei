<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

require 'db.php';

function tokenize($text) {
    $text = mb_strtolower($text ?? '', 'UTF-8');
    $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
    $text = preg_replace('/\s+/u', ' ', trim($text));
    if ($text === '') {
        return [];
    }
    return array_values(array_filter(explode(' ', $text)));
}

function termFrequency($tokens) {
    $tf = [];
    foreach ($tokens as $token) {
        if (!isset($tf[$token])) {
            $tf[$token] = 0;
        }
        $tf[$token]++;
    }
    return $tf;
}

$categorii = $conn->query("SELECT DISTINCT categorie FROM products ORDER BY categorie");
$categorieSelectata = trim($_GET['categorie'] ?? '');
$q = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM products";
$params = [];
$types = "";

if ($categorieSelectata !== '') {
    $sql .= " WHERE categorie = ?";
    $params[] = $categorieSelectata;
    $types .= "s";
}

$sql .= " ORDER BY categorie, nume";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

$allProducts = [];
while ($row = $res->fetch_assoc()) {
    $allProducts[] = $row;
}

$products = $allProducts;

if ($q !== '') {
    $queryTerms = tokenize($q);
    $N = count($allProducts);

    $df = [];
    foreach ($allProducts as $product) {
        $documentText = ($product['nume'] ?? '') . ' ' . ($product['descriere'] ?? '');
        $tokens = tokenize($documentText);
        $uniqueTokens = array_unique($tokens);

        foreach ($uniqueTokens as $term) {
            if (!isset($df[$term])) {
                $df[$term] = 0;
            }
            $df[$term]++;
        }
    }

    $scoredProducts = [];

    foreach ($allProducts as $product) {
        $titleTokens = tokenize($product['nume'] ?? '');
        $descTokens = tokenize($product['descriere'] ?? '');

        $tfTitle = termFrequency($titleTokens);
        $tfDesc = termFrequency($descTokens);

        $score = 0.0;

        foreach ($queryTerms as $term) {
            $tf = ($tfTitle[$term] ?? 0) * 2 + ($tfDesc[$term] ?? 0);
            if ($tf <= 0) {
                continue;
            }

            $idf = log(($N + 1) / (($df[$term] ?? 0) + 1)) + 1;
            $score += $tf * $idf;
        }

        if ($score > 0) {
            $product['score'] = $score;
            $scoredProducts[] = $product;
        }
    }

    usort($scoredProducts, function ($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    $products = $scoredProducts;
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Produse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="user_dashboard.php">🏠 Acasă</a>
    <a href="wishlist.php">⭐ Wishlist</a>
    <a href="cart.php">🛒 Coș</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="container">
    <h2>Răsfoire produse</h2>

<form method="GET" style="margin-bottom:20px;">
    
    <div style="margin-bottom:10px;">
        <label for="cat">Selectează categoria:</label><br>
        <select id="cat" name="categorie">
            <option value="">Toate</option>
        </select>
    </div>

    <div style="display:flex; align-items:center; gap:10px;">
        <label for="q" style="min-width:140px;">Căutare TF-IDF:</label>

        <input 
            type="text" 
            id="q" 
            name="q"
            placeholder="Ex: iphone apple telefon"
            value="<?= htmlspecialchars($q) ?>"
            style="padding:8px; width:250px;"
        >

        <button type="submit">Caută</button>

        <a href="user_products.php" style="margin-left:10px;">Resetează</a>
    </div>

</form>

    <?php if ($q !== ''): ?>
        <p>
            Rezultate pentru: <strong><?= htmlspecialchars($q) ?></strong>
            <?php if ($categorieSelectata !== ''): ?>
                în categoria <strong><?= htmlspecialchars($categorieSelectata) ?></strong>
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <p>Nu s-au găsit produse.</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $row): ?>
                <div class="product-card">

                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="product-img" alt="<?= htmlspecialchars($row['nume']) ?>">
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($row['nume']) ?></h3>
                    <p><?= htmlspecialchars($row['descriere']) ?></p>
                    <p class="price"><?= number_format((float)$row['pret'], 2) ?> lei</p>

                    <p><strong>Categorie:</strong> <?= htmlspecialchars($row['categorie']) ?></p>
                    <p><strong>Stoc:</strong> <?= (int)$row['stoc'] ?></p>

                    <?php if (isset($row['score'])): ?>
                        <p><strong>Scor TF-IDF:</strong> <?= number_format((float)$row['score'], 4) ?></p>
                    <?php endif; ?>

                    <div class="product-actions">
                        <a href="product_details.php?id=<?= (int)$row['id'] ?>">
                            <button type="button">Vezi detalii</button>
                        </a>

                        <a href="wishlist_add.php?id=<?= (int)$row['id'] ?>">
                            <button type="button">⭐ Favorite</button>
                        </a>

                        <a href="cart_add.php?id=<?= (int)$row['id'] ?>">
                            <button type="button">🛒 Adaugă în coș</button>
                        </a>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>