<?php
session_start();
require_once "config/config.php";

header('Content-Type: application/json');

$response = ["ok" => false, "message" => "Erreur inconnue"];

// Sécurité → vérifier méthode
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["ok" => false, "message" => "Méthode invalide"]);
    exit;
}

// Récupère l’action (login ou register)
$action = $_POST['action'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$username || !$password) {
    echo json_encode(["ok" => false, "message" => "Champs requis ❌"]);
    exit;
}

try {
    if ($action === "register") {
        // Vérifier si déjà pris
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username=?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo json_encode(["ok" => false, "message" => "Nom déjà pris ❌"]);
            exit;
        }

        // Enregistrer
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, password_hash($password, PASSWORD_BCRYPT)]);
        echo json_encode(["ok" => true, "message" => "Inscription réussie ✅ Connecte-toi"]);
        exit;

    } elseif ($action === "login") {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo json_encode(["ok" => true, "message" => "Connexion réussie ✅"]);
            exit;
        } else {
            echo json_encode(["ok" => false, "message" => "Identifiants incorrects ❌"]);
            exit;
        }
    }
} catch (Exception $e) {
    echo json_encode(["ok" => false, "message" => "Erreur serveur : " . $e->getMessage()]);
    exit;
}
