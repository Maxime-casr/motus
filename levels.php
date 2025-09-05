<?php
session_start();
require_once "config/config.php";
require_once "classes/Game.php";
require_once "classes/Score.php";

if (!isset($_SESSION['user_id'])) { 
  header("Location: index.php"); 
  exit; 
}

$user_id = (int)$_SESSION['user_id'];

// max_level depuis users
$st = $pdo->prepare("SELECT max_level FROM users WHERE id=?");
$st->execute([$user_id]);
$max_level = (int)($st->fetchColumn() ?: 1);


$levels = Game::getLevels();


$best_map = Score::getAllBestScores($user_id);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><title>Motus - Niveaux</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="app">
    <div class="header">
      <div class="title">Niveaux</div>
    </div>


    <div class="levels">
      <?php foreach ($levels as $lvl):
        $lvl = (int)$lvl;
        $locked = $lvl > $max_level;
        $score = $best_map[$lvl] ?? 0;
      ?>
        <div class="level-card <?= $locked ? 'locked' : '' ?>">
          <div class="level-title">Niveau <?= $lvl ?></div>
          <div class="level-meta">Meilleur score : <strong><?= $score ?></strong> pts</div>
          <div class="level-actions">
            <?php if (!$locked): ?>
              <a class="btn" href="game.php?level=<?= $lvl ?>">Jouer</a>
            <?php else: ?>
              <span class="badge">🔒 Verrouillé</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="footer">
      <a class="link" href="home.php">← Retour à l'accueil</a>
    </div>
  </div>
</body>
</html>

