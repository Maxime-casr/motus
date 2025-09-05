<?php
session_start(); require_once "config/config.php";
require_once "config/config.php";
require_once "classes/User.php";
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$user_id = (int)$_SESSION['user_id'];
$max_level = User::getMaxLevel($user_id);

?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Motus — Accueil</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="home-screen">
    <div class="home-title">MOTUS</div>

    <div class="home-buttons">
      <a class="btn btn-menu" href="levels.php">Niveaux</a>
      <a class="btn btn-menu" href="wall.php">Classement</a>
    </div>

    <div class="info">Niveau max débloqué : <strong><?= $max_level ?></strong></div>

    <a class="logout-btn" href="logout.php">Déconnexion</a>
  </div>
</body>
</html>



