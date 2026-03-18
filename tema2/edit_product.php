<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: admin_products.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "Produs inexistent.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nume = trim($_POST['nume'] ?? '');
    $descriere = trim($_POST['descriere'] ?? '');
    $specificatii = trim($_POST['specificatii'] ?? '');
    $pret = (float)($_POST['pret'] ?? 0);
    $stoc = (int)($_POST['stoc'] ?? 0);
    $categorie = trim($_POST['categorie'] ?? '');
    $furnizor = trim($_POST['furnizor'] ?? '');
    $livrare = trim($_POST['livrare'] ?? '');

    $imageName = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $extImg = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowedImg = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($extImg, $allowedImg, true)) {
            $imageName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['image']['name']));
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
        }
    }

    $pdfFileName = $product['pdf_file'] ?? null;
    if (!empty($_FILES['pdf_file']['name'])) {
        $extPdf = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));

        if ($extPdf === 'pdf') {
            $pdfFileName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['pdf_file']['name']));
            move_uploaded_file($_FILES['pdf_file']['tmp_name'], "pdfs/" . $pdfFileName);
        }
    }

    $stmt = $conn->prepare("
        UPDATE products
        SET nume = ?, descriere = ?, specificatii = ?, pret = ?, stoc = ?, categorie = ?, furnizor = ?, livrare = ?, image = ?, pdf_file = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "sssdisssssi",
        $nume,
        $descriere,
        $specificatii,
        $pret,
        $stoc,
        $categorie,
        $furnizor,
        $livrare,
        $imageName,
        $pdfFileName,
        $id
    );

    $stmt->execute();
    header("Location: admin_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Editare produs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php">⬅ Dashboard</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="container">
    <h2>Editare produs</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Nume produs</label>
        <input type="text" name="nume" value="<?= htmlspecialchars($product['nume']) ?>" required>

        <label>Descriere</label>
        <textarea name="descriere"><?= htmlspecialchars($product['descriere']) ?></textarea>

        <label>Specificații</label>
        <textarea name="specificatii"><?= htmlspecialchars($product['specificatii'] ?? '') ?></textarea>

        <label>Preț (lei)</label>
        <input type="number" step="0.01" name="pret" value="<?= htmlspecialchars($product['pret']) ?>" required>

        <label>Stoc</label>
        <input type="number" name="stoc" value="<?= (int)$product['stoc'] ?>" required>

        <label>Categorie</label>
        <input type="text" name="categorie" value="<?= htmlspecialchars($product['categorie']) ?>" required>

        <label>Furnizor</label>
        <input type="text" name="furnizor" value="<?= htmlspecialchars($product['furnizor'] ?? '') ?>">

        <label>Modalitate livrare</label>
        <input type="text" name="livrare" value="<?= htmlspecialchars($product['livrare'] ?? '') ?>">

        <label>Imagine produs</label>
        <?php if (!empty($product['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($product['image']) ?>" style="max-width:120px; display:block; margin-bottom:10px;" alt="">
        <?php endif; ?>
        <input type="file" name="image" accept="image/*">

        <label>PDF produs</label>
        <?php if (!empty($product['pdf_file'])): ?>
            <p>
                <a href="pdfs/<?= htmlspecialchars($product['pdf_file']) ?>" target="_blank">Vezi PDF-ul curent</a>
            </p>
        <?php endif; ?>
        <input type="file" name="pdf_file" accept="application/pdf">

        <button type="submit">💾 Salvează modificările</button>
    </form>
</div>

</body>
</html>