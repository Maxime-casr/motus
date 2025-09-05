<?php
session_start();
require_once "classes/User.php";
require_once "classes/Score.php";

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["ok" => false, "error" => "Non connecté"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$level   = (int)($_POST['level'] ?? 0);
$attempts = (int)($_POST['attempts'] ?? 0);

if ($level <= 0 || $attempts <= 0) {
    echo json_encode(["ok" => false, "error" => "Paramètres invalides"]);
    exit;
}

$score = max(0, 100 - ($attempts - 1) * 10);


$bestBefore = Score::getBestScore($user_id, $level);
$unlocked = false;

if ($score > $bestBefore) {
    Score::saveBestScore($user_id, $level, $score);
}

$maxLevel = User::getMaxLevel($user_id);
if ($level == $maxLevel) {
    User::unlockNextLevel($user_id);
    $unlocked = true;
}

echo json_encode([
    "ok" => true,
    "score" => $score,
    "unlocked" => $unlocked
]);

