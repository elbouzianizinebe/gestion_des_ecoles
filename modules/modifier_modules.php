<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$id_md = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT * FROM modules WHERE id_md = ?');
$stmt->execute([$id_md]);
$modules = $stmt->fetch();

if (!$modules) {
    header('Location: liste_modules.php');
    exit;
}
$nom = $modules['nom'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    if ($nom === '') {
        $erreur = "Le nom du module est obligatoire.";
    } else {
        try {
            $stmt = $connexion->prepare('UPDATE modules SET nom = ? WHERE id_md = ?');
            $stmt->execute([$nom, $id_md]);
            header('Location: liste_modules.php');
            exit;
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Ce module existe déjà." : "Impossible de modifier le module.";
        }
    }
}

$section = 'modules';
$pageTitle = 'Modifier le module';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Modifier le module</h1></header>
<?php if ($erreur): ?>
    <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<form method="post">
     <div class="field">
    <label for="nom">Nom Du Module:</label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" required>
    </div>
    <div class="form-actions">
    <button type="submit">Modifier</button>
    <a class="button button--quiet" href="liste_modules.php">Annuler</a>
    </div>
</form>



