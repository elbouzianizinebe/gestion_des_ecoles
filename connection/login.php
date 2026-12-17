<?php
session_start();
require __DIR__ . '/connexion.php';
// require 'login.php';

//if (!empty($_SESSION['id'])) {
// $erreur = "t2eked mn les donnee";
//header('Location: ../index.php');
//  exit();
//} else {
// echo "bonjouuur";
//  }


$erreur = '';
$succes = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    // $stmt = $connexion->prepare("SELECT * FROM admin_etudiants WHERE email  like ?");
    // $stmt->execute([$email]);
    // $admin_etudiant = $stmt->fetch();
    $stmt = $connexion->prepare("SELECT * FROM admin_etudiants where email = ? ");
    $stmt->execute([$email]);
    $admin_etudiant = $stmt->fetch();

    if (!$admin_etudiant || !password_verify($mdp, $admin_etudiant['mot_de_passe'])) {
        $erreur = "Adresse e-mail ou mot de passe incorrect.";
    } else {
        session_regenerate_id(true);
        $_SESSION['id'] = $admin_etudiant['id'];
        setcookie("isAdmin", $admin_etudiant['id'], time() + (86400 * 30), "/");
        header("Location: ../index.php");
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1c3027">
    <title>Connexion · Gestion scolaire</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="auth">
    <aside class="auth-cover">
        <div class="brand">
            <span class="brand-mark" aria-hidden="true"></span>
            <span>Gestion scolaire</span>
        </div>
        <p class="auth-title">Étudiants<br>et classes.</p>
        <div class="auth-art" aria-hidden="true"></div>
    </aside>
    <main class="auth-main">
        <div class="auth-form">
            <h1>Connexion</h1>
            <?php if ($erreur): ?>
                <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>
            <form method="post">
                <div class="form-fields">
                    <div class="field">
                        <label for="email">Adresse e-mail</label>
                        <input type="email" id="email" name="email" autocomplete="username" required>
                    </div>
                    <div class="field">
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp" name="mdp" autocomplete="current-password" required>
                    </div>
                </div>
                <button class="button" type="submit">Se connecter <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </main>
    <?php require __DIR__ . '/../includes/toast.php'; ?>
</body>
</html>
