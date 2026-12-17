<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT nom FROM classes WHERE id_cls = ? AND class_deleted = 0');
$stmt->execute([$id]);
$classe = $stmt->fetch();

if (!$classe) {
    header('Location: listes_classes.php');
    exit;
}

$nom = $classe['nom'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    if ($nom === '') {
        $erreur = "Le nom de la classe est obligatoire.";
    } else {
        try {
            $stmt = $connexion->prepare('UPDATE classes SET nom = ? WHERE id_cls = ?');
            $stmt->execute([$nom, $id]);
            $_SESSION['flash'] = "Classe modifiée avec succès.";
            header('Location: listes_classes.php');
            exit;
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Cette classe existe déjà." : "Impossible de modifier la classe.";
        }
    }
}

$section = 'classes';
$pageTitle = 'Modifier la classe';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Modifier la classe</h1></header>

<div class="panel form-panel form-panel--short">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form method="post">
        <div class="field">
            <label for="nom">Nom de la classe</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" required>
        </div>
        <div class="form-actions">
            <button class="button" type="submit">Enregistrer</button>
            <a class="button button--quiet" href="listes_classes.php">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
