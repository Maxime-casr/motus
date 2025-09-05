<?php
session_start();

require_once "classes/User.php";
require_once "classes/Game.php";
require_once "classes/Score.php";


if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$user_id = $_SESSION['user_id'];
$max_level = User::getMaxLevel($user_id);

$current_level = isset($_GET['level']) ? (int)$_GET['level'] : $max_level;
$current_level = max(1, min($current_level, $max_level));

$word = Game::getRandomWord($current_level);

$best_score = Score::getBestScore($user_id, $current_level);


$maxAttempts = 6;
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><title>Motus — Jeu (Niveau <?= $current_level ?>)</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="app">
  <div class="game-header">
    <a class="btn" href="levels.php">Changer de niveau</a>
    <div class="game-level">Niveau <?= $current_level ?></div>
    <a class="btn" href="home.php">Accueil</a>
    </div>
  </div>

  <div id="grid">
  <?php for ($r = 0; $r < $maxAttempts; $r++): ?>
    <div class="row <?= $r === 0 ? 'row-active' : '' ?>" data-row="<?= $r ?>">
      <?php for ($c = 0; $c < strlen($word); $c++): ?>
        <div class="cell" 
             data-row="<?= $r ?>" 
             data-col="<?= $c ?>">
          <?php if ($r === 0 && $c === 0): ?>
            <?= $word[0] ?>
          <?php endif; ?>
        </div>
      <?php endfor; ?>
    </div>
  <?php endfor; ?>
</div>



    <div class="controls">
    <button id="validateBtn" class="btn" onclick="submitGuess()" disabled>Valider</button>
    </div>

    <div id="gameMessage" class="game-message"></div>

  <div class="game-info">
    <div>Mot de <strong><?= strlen($word) ?></strong> lettres</div>
    <div>Tentatives disponibles : <strong><?= $maxAttempts ?></strong></div>
    <div>Meilleur score à ce niveau : <strong><?= $best_score ?> pts</strong></div>
  </div>

  <div class="footer">
    <a class="link" href="logout.php">Déconnexion</a>
  </div>
</div>

  <script>
    window.GAME_CONFIG = {
        word: "<?= $word ?>",
        maxAttempts: <?= $maxAttempts ?>,
        currentLevel: <?= $current_level ?>
    };
    </script>
    <script src="assets/js/game.js"></script>
</body>
</html>

