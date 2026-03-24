<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user_id'];
$vehicule = $_POST['vehicule_id'] ?? null;
$date_debut = $_POST['date_debut'] ?? '';
$date_fin = $_POST['date_fin'] ?? '';

// Vérifications basiques
if (!$vehicule || empty($date_debut) || empty($date_fin)) {
    die("Erreur : données manquantes.");
}

if ($date_fin < $date_debut) {
    die("Erreur : date de fin invalide.");
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO reservations (user_id, vehicule_id, date_debut, date_fin, statut)
        VALUES (?, ?, ?, ?, 'Confirmée')
    ");

    $stmt->execute([$user, $vehicule, $date_debut, $date_fin]);

    header("Location: reservations.php");
    exit;

} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
