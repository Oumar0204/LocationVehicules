<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM vehicules WHERE disponible = 1");
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Véhicules</title>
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
<h1>🚗 Véhicules disponibles</h1>

<table>
<tr>
    <th>Marque</th>
    <th>Modèle</th>
    <th>Prix / jour</th>
    <th>Réserver</th>
</tr>

<?php foreach ($vehicules as $v): ?>
<tr>
    <td><?= htmlspecialchars($v['marque']) ?></td>
    <td><?= htmlspecialchars($v['modele']) ?></td>
    <td><?= $v['prix_jour'] ?> €</td>
    <td>
        <form method="POST" action="reserver.php">
            <input type="hidden" name="vehicule_id" value="<?= $v['id'] ?>">
            <input type="date" name="date_debut" required>
            <input type="date" name="date_fin" required>
            <button type="submit">Réserver</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>

</div>
</body>
</html>
