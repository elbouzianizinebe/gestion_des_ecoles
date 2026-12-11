<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$id_pr = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT * FROM profs WHERE id_pr = ?');
$stmt->execute([$id_pr]);
$profs = $stmt->fetch();

if (!$profs) {
    header('Location: listes_des_prof.php');
    exit;
}
$nom = $profs['nom'];
$prenom = $profs['prenom'];
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');

    if ($nom === '' || $prenom === '') {
        $erreur = "Le nom et le prénom du professeur sont obligatoires.";
    } else {
        try {
            $stmt = $connexion->prepare('UPDATE profs SET nom = ?, prenom = ? WHERE id_pr = ?');
            $stmt->execute([$nom, $prenom, $id_pr]);
            header('Location: listes_des_prof.php');
            exit;
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Ce professeur existe déjà." : "Impossible de modifier le professeur.";
        }
    }
}

$section = 'profs';
$pageTitle = 'Modifier le professeur';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Modifier le professeur</h1></header>
<?php if ($erreur): ?>
    <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<form method="post">
     <div class="field">
    <label for="nom">Nom Du Professeur:</label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" required>
    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" maxlength="100" required>
    </div>
    <div class="form-actions">
    <button type="submit">Modifier</button>
    <a class="button button--quiet" href="listes_des_prof.php">Annuler</a>
    </div>
</form>



