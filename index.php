<?php
session_start();
require_once "config/config.php";
if (isset($_SESSION['user_id'])) { header("Location: home.php"); exit; }

$message = "";


if (isset($_POST['register'])) {
    $message = User::register($_POST['username'], $_POST['password']);
}
if (isset($_POST['login'])) {
    $message = User::login($_POST['username'], $_POST['password']);
}

?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><title>Motus - Connexion</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="app">
    <div class="header"><div class="title">MOTUS</div></div>
    <p class="info" style="color:#fca5a5;min-height:20px;"><?= htmlspecialchars($message) ?></p>

    <h2>Connexion</h2>
    <form id="loginForm" class="controls">
    <input class="input" type="text" name="username" placeholder="Nom d'utilisateur" required>
    <input class="input" type="password" name="password" placeholder="Mot de passe" required>
    <button class="btn">Se connecter</button>
    </form>

    <h2 style="margin-top:16px;">Inscription</h2>
    <form id="registerForm" class="controls">
    <input class="input" type="text" name="username" placeholder="Nom d'utilisateur" required>
    <input class="input" type="password" name="password" placeholder="Mot de passe" required>
    <button class="btn">S'inscrire</button>
    </form>

    <p class="info" id="message" style="color:#fca5a5;min-height:20px;"></p>

  </div>
  <script>
    function handleForm(formId, action) {
    const form = document.getElementById(formId);
    form.addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        formData.append("action", action);

        fetch("auth.php", {
        method: "POST",
        body: formData
        })
        .then(r => r.json())
        .then(data => {
        const msg = document.getElementById("message");
        msg.textContent = data.message;

        if (data.ok && action === "login") {
            window.location.href = "home.php";
        }
        })
        .catch(err => {
        document.getElementById("message").textContent = "Erreur réseau ❌";
        });
    });
    }

    handleForm("loginForm", "login");
    handleForm("registerForm", "register");
    </script>

</body>
</html>

