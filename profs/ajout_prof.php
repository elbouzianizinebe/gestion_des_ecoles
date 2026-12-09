<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$erreur='';
$message='';
 $nom = trim($_POST['nom'] ?? '');
       $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
     
    if ($nom === ''&& $prenom === '' && $email === '') {
        $erreur = "Tous les champs sont obligatoires.";
    }
    elseif (!filter_var($email , FILTER_VALIDATE_EMAIL)){
        $erreur = "email invalide.";
    } else {
        try {
            $stmt = $connexion->prepare("INSERT INTO profs (nom, prenom, email) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email]);
            $message = "Professeur ajouté.";
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Ce professeur existe déjà." : "Impossible d'ajouter le professeur.";
        }
    }
}
$profs = $connexion->query('SELECT *FROM profs')->fetchAll();
$section = 'profs';
$pageTitle = 'Nouvelle inscription';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Nouvelle inscription</h1></header>
<div class="panel form-panel">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form action="ajout_prof.php" method="post">
        <div class="form-fields form-fields--columns">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
            </div><br>
            <div class="field">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
            </div><br>
            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div><br>
             <div class="form-actions">
            <a class="button" type="submit" name="inscrire" href="listes_des_prof.php">Inscrire le prof</button>
            <a class="button button--quiet" href="listes_des_etudiants.php">Annuler</a>
        </div>
    </form>