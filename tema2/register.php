<?php
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $preferred_category = $_POST['preferred_category'] ?? '';
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;

    if ($username === '' || $password === '' || $email === '') {
        $error = "Completează toate câmpurile obligatorii.";
    } else {
        // verificare username existent
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Username deja existent.";
        } else {
            $stmt = $conn->prepare("
                INSERT INTO users (username, password, role, email, preferred_category, newsletter)
                VALUES (?, ?, 'user', ?, ?, ?)
            ");
            $stmt->bind_param(
                "ssssi",
                $username,
                $password,
                $email,
                $preferred_category,
                $newsletter
            );
            $stmt->execute();

            $success = "Cont creat cu succes. Te poți autentifica.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Înregistrare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h2>Creare cont</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Username *</label>
            <input type="text" name="username" required>

            <label>Parolă *</label>
            <input type="password" name="password" required>

            <label>Email *</label>
            <input type="email" name="email" required>

            <label>Categorie preferată</label>
            <select name="preferred_category">
                <option value="">-- alege --</option>
                <option value="Telefoane">Telefoane</option>
                <option value="Laptopuri">Laptopuri</option>
                <option value="Accesorii">Accesorii</option>
            </select>

            <label>
                <input type="checkbox" name="newsletter" value="1">
                Doresc să primesc notificări
            </label>

            <button type="submit">Înregistrează-te</button>
        </form>

        <p class="auth-footer">
            Ai deja cont?
            <a href="index.php">Autentificare</a>
        </p>
    </div>
</div>

</body>
</html>
