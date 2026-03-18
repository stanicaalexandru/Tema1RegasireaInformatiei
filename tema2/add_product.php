<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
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

    $numeImagine = null;
    if (!empty($_FILES['imagine']['name'])) {
        $extImg = strtolower(pathinfo($_FILES['imagine']['name'], PATHINFO_EXTENSION));
        $allowedImg = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($extImg, $allowedImg, true)) {
            $numeImagine = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['imagine']['name']));
            move_uploaded_file($_FILES['imagine']['tmp_name'], 'uploads/' . $numeImagine);
        }
    }

    $pdfFileName = null;
    if (!empty($_FILES['pdf_file']['name'])) {
        $extPdf = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));

        if ($extPdf === 'pdf') {
            $pdfFileName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['pdf_file']['name']));
            move_uploaded_file($_FILES['pdf_file']['tmp_name'], 'pdfs/' . $pdfFileName);
        }
    }

    $stmt = $conn->prepare("
        INSERT INTO products
        (nume, descriere, specificatii, pret, stoc, furnizor, categorie, image, livrare, pdf_file)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssdisssss",
        $nume,
        $descriere,
        $specificatii,
        $pret,
        $stoc,
        $furnizor,
        $categorie,
        $numeImagine,
        $livrare,
        $pdfFileName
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
    <title>Adăugare produs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php">⬅ Dashboard</a>
    <a href="admin_products.php">📦 Produse</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="container">
    <h2>Adăugare produs</h2>

    <form method="post" enctype="multipart/form-data">
        <label>Nume produs</label>
        <input type="text" name="nume" required>

        <label>Descriere</label>
        <textarea name="descriere" required></textarea>

        <label>Specificații</label>
        <textarea name="specificatii"></textarea>

        <label>Preț</label>
        <input type="number" step="0.01" name="pret" required>

        <label>Stoc</label>
        <input type="number" name="stoc" required>

        <label>Categorie</label>
        <input type="text" name="categorie" required>

        <label>Furnizor</label>
        <input type="text" name="furnizor" placeholder="Ex: Apple, Samsung">

        <label>Modalitate livrare</label>
        <input type="text" name="livrare" placeholder="Ex: Curier, Easybox">

        <label>Imagine produs</label>
        <input type="file" name="imagine" accept="image/*">

        <label>Fișă PDF produs</label>
        <input type="file" name="pdf_file" accept="application/pdf">

        <button type="submit">Salvează produs</button>
    </form>
</div>

</body>
</html>