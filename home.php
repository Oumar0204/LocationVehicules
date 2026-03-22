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
    <title>Accueil - Location de véhicules</title>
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
            <h1>Bienvenue <?= htmlspecialchars($_SESSION['prenom']) ?> <?= htmlspecialchars($_SESSION['nom']) ?></h1>
            <p>Vous êtes connecté à votre espace de location de véhicules.</p>
            <p><strong>Identifiant :</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
        </div>

        <div class="card">
            <h2>Accès rapide</h2>
            <p><a class="btn" href="vehicules.php">Voir les véhicules</a></p>
            <p><a class="btn" href="reservations.php">Voir mes réservations</a></p>
            <p><a class="btn" href="compte.php">Mon compte</a></p>
        </div>
    </div>

</body>
</html>
