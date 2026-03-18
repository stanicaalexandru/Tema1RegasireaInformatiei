<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
require 'db.php';

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Administrare Produse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Administrare produse</h2>
    <p><a href="admin_dashboard.php">Înapoi la dashboard</a> | <a href="logout.php">Logout</a></p>

    <p><a href="add_product.php">+ Adaugă produs</a></p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nume</th>
            <th>Categorie</th>
            <th>Preț</th>
            <th>Stoc</th>
            <th>PDF</th>
            <th>Acțiuni</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['nume']) ?></td>
                <td><?= htmlspecialchars($row['categorie']) ?></td>
                <td><?= number_format((float)$row['pret'], 2) ?></td>
                <td><?= (int)$row['stoc'] ?></td>
                <td>
                    <?php if (!empty($row['pdf_file'])): ?>
                        <a href="pdfs/<?= htmlspecialchars($row['pdf_file']) ?>" target="_blank">PDF</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit_product.php?id=<?= (int)$row['id'] ?>">Editează</a> |
                    <a href="delete_product.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>