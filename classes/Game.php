<?php
require_once __DIR__ . "/Database.php";


class Game {

    public static function getLevels() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query("SELECT DISTINCT level FROM words ORDER BY level ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getRandomWord($level) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT word FROM words WHERE level=? ORDER BY RAND() LIMIT 1");
        $stmt->execute([$level]);
        return strtoupper($stmt->fetchColumn() ?: "MOTUS");
    }
}


