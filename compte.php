<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon compte - Location de véhicules</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <a href="home.php">Accueil</a>
        <a href="vehicules.php">Véhicules</a>
        <a href="reservations.php">Réservations</a>
        <a href="compte.php">Compte</a>
        <a href="logout.php">Déconnexion</a>
    </div>

    <div class="page">
        <div class="card">
            <h1>Mon compte</h1>

            <p><strong>Nom :</strong> <?= htmlspecialchars($_SESSION['nom']) ?></p>
            <p><strong>Prénom :</strong> <?= htmlspecialchars($_SESSION['prenom']) ?></p>
            <p><strong>Identifiant :</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
        </div>
    </div>

</body>
</html>
