<?php
session_start();
require_once 'config.php';

$user = $_SESSION['user_id'];
$vehicule = $_POST['vehicule_id'];

$pdo->prepare("INSERT INTO reservations(user_id,vehicule_id) VALUES (?,?)")
    ->execute([$user,$vehicule]);

header("Location: reservations.php");
