<?php
session_start();
require_once 'config.php';

// Nombre de tentatives restantes
if (!isset($_SESSION['tentatives'])) {
    $_SESSION['tentatives'] = 3;
}

// Message d'erreur éventuel
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($_SESSION['tentatives'] <= 0) {
        $_SESSION['error'] = "Compte bloqué : trop de tentatives.";
        header("Location: login.php");
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Connexion avec identifiant OU email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Réinitialise les tentatives
        $_SESSION['tentatives'] = 3;

        // Stocke les infos utilisateur
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['email'] = $user['email'];

        header("Location: home.php");
        exit;
    } else {
        $_SESSION['tentatives']--;

        if ($_SESSION['tentatives'] > 0) {
            $_SESSION['error'] = "Identifiants incorrects. Tentatives restantes : " . $_SESSION['tentatives'];
        } else {
            $_SESSION['error'] = "Compte bloqué : vous avez utilisé les 3 tentatives.";
        }

        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Location de véhicules</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="center-page">
    <div class="container">
        <h2>Connexion</h2>

        <?php if (!empty($error)): ?>
            <p style="color:red; text-align:center; font-weight:bold;"><?= $error ?></p>
        <?php endif; ?>

        <p style="text-align:center;">
            Tentatives restantes : <strong><?= $_SESSION['tentatives'] ?></strong>
        </p>

        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="Identifiant ou email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Connexion</button>
        </form>

        <div class="link">
            <a href="creationdecompte.php">Créer un compte</a>
        </div>
    </div>
</body>
</html>
