<?php
require_once __DIR__ . "/Database.php";

class User {
    
    public static function register($username, $password) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        return $stmt->execute([$username, password_hash($password, PASSWORD_BCRYPT)]);
    }

    public static function login($username, $password) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return true;
        }
        return false;
    }

    public static function getMaxLevel($user_id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT max_level FROM users WHERE id=?");
        $stmt->execute([$user_id]);
        return (int)($stmt->fetchColumn() ?: 1);
    }

    public static function updateMaxLevel($user_id, $new_level) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("UPDATE users SET max_level=? WHERE id=? AND ? > max_level");
        $stmt->execute([$new_level, $user_id, $new_level]);
    }
    public static function unlockNextLevel($user_id) {
        $pdo = Database::getInstance();
        $st = $pdo->prepare("UPDATE users SET max_level = max_level + 1 WHERE id=?");
        $st->execute([$user_id]);
    }
}
