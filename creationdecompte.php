<?php
session_start();
require_once 'config.php';

$error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    // Vérification champs vides
    if (empty($prenom) || empty($nom) || empty($username) || empty($email) || empty($password)) {
        $errors[] = "Tous les champs sont obligatoires.";
    }

    // Vérification mot de passe
    if (strlen($password) < 14) {
        $errors[] = "Mot de passe trop court (14 caractères minimum).";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Il manque une majuscule.";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Il manque une minuscule.";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Il manque un chiffre.";
    }
    if (!preg_match('/[\W]/', $password)) {
        $errors[] = "Il manque un caractère spécial.";
    }

    // Vérification email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresse email invalide.";
    }

    if (!empty($errors)) {
        $_SESSION['register_error'] = implode("<br>", $errors);
        header("Location: creationdecompte.php");
        exit;
    }

    // Vérifie si username ou email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);

    if ($stmt->fetch()) {
        $_SESSION['register_error'] = "Nom d'utilisateur ou email déjà utilisé.";
        header("Location: creationdecompte.php");
        exit;
    }

    // Hash du mot de passe
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertion en base
    $stmt = $pdo->prepare("
        INSERT INTO users (prenom, nom, username, email, password)
        VALUES (?, ?, ?, ?, ?)
    ");

    $ok = $stmt->execute([$prenom, $nom, $username, $email, $hash]);

    if ($ok) {
        header("Location: login.php");
        exit;
    } else {
        $_SESSION['register_error'] = "Erreur lors de la création du compte.";
        header("Location: creationdecompte.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte - Location</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 380px;
        }

        h2 {
            text-align: center;
            margin-top: 0;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input {
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #1f7a33;
        }

        .link {
            text-align: center;
            margin-top: 1rem;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .rules {
            margin: 10px 0;
            font-size: 14px;
            background: #f8f8f8;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
        }

        .rules p {
            margin: 5px 0;
        }

        .invalid {
            color: red;
        }

        .valid {
            color: green;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Créer un compte</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="creationdecompte.php">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="text" name="username" placeholder="Identifiant" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" id="password" name="password" placeholder="Mot de passe" required>

        <div class="rules">
            <p id="rule-length" class="invalid">Minimum 14 caractères</p>
            <p id="rule-upper" class="invalid">Au moins 1 majuscule</p>
            <p id="rule-lower" class="invalid">Au moins 1 minuscule</p>
            <p id="rule-digit" class="invalid">Au moins 1 chiffre</p>
            <p id="rule-special" class="invalid">Au moins 1 caractère spécial</p>
        </div>

        <button type="submit">Créer le compte</button>
    </form>

    <div class="link">
        <a href="login.php">Déjà un compte ? Connexion</a>
    </div>
</div>

<script>
const pwd = document.getElementById("password");

pwd.addEventListener("input", () => {
    const value = pwd.value;

    document.getElementById("rule-length").className =
        value.length >= 14 ? "valid" : "invalid";

    document.getElementById("rule-upper").className =
        /[A-Z]/.test(value) ? "valid" : "invalid";

    document.getElementById("rule-lower").className =
        /[a-z]/.test(value) ? "valid" : "invalid";

    document.getElementById("rule-digit").className =
        /[0-9]/.test(value) ? "valid" : "invalid";

    document.getElementById("rule-special").className =
        /[\W]/.test(value) ? "valid" : "invalid";
});
</script>
</body>
</html>
