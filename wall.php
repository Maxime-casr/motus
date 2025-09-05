<?php
session_start();

require_once "classes/User.php";
require_once "classes/Game.php";
require_once "classes/Score.php";
require_once "config/config.php";

$top = Score::getRanking(10);

?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><title>Motus — Classement</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="app">
    <div class="header"><div class="title">Classement</div></div>

    <div class="table-wrap">
      <table>
        <thead><tr><th class="rank">#</th><th>Joueur</th><th>Niveau max</th><th>Score au niveau max</th></tr></thead>
        <tbody>
          <?php $i=1; foreach($top as $r): ?>
          <tr>
            <td class="rank"><?= $i++ ?></td>
            <td><?= htmlspecialchars($r['username']) ?></td>
            <td><?= (int)$r['max_level'] ?></td>
            <td><?= (int)$r['score_on_max'] ?> pts</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="footer">
      <a class="link" href="home.php">← Accueil</a>
    </div>
  </div>
</body>
</html>

