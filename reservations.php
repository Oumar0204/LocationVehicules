<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("
SELECT r.*, v.marque, v.modele
FROM reservations r
JOIN vehicules v ON r.vehicule_id = v.id
WHERE r.user_id = ?
ORDER BY r.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes réservations</title>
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
<h1>📅 Mes réservations</h1>

<?php if (empty($reservations)): ?>
    <p>Aucune réservation.</p>
<?php else: ?>

<table>
<tr>
    <th>Véhicule</th>
    <th>Date début</th>
    <th>Date fin</th>
    <th>Statut</th>
</tr>

<?php foreach ($reservations as $r): ?>
<tr>
    <td><?= htmlspecialchars($r['marque']) ?> <?= htmlspecialchars($r['modele']) ?></td>
    <td><?= $r['date_debut'] ?></td>
    <td><?= $r['date_fin'] ?></td>
    <td><?= $r['statut'] ?></td>
</tr>
<?php endforeach; ?>

</table>

<?php endif; ?>

</div>

</div>
</body>
</html>
