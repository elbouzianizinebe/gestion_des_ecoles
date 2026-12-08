<?php    
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$erreur = '';
$message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    if ($nom === '') {
        $erreur = "Le nom de la classe est obligatoire.";
    } else {
        try {
            $stmt = $connexion->prepare("INSERT INTO classes (nom) VALUES (?)");
            $stmt->execute([$nom]);
            $message = "Classe ajoutée.";
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Cette classe existe déjà." : "Impossible d'ajouter la classe.";
        }
    }
}

$section = 'classes';
$pageTitle = 'Ajouter une classe';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Ajouter une classe</h1></header>

<div class="panel form-panel form-panel--short">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <?php if ($message): ?>
        <p class="notice notice--success" role="status"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <div class="field">
            <label for="nom">Nom de la classe</label>
            <input type="text" id="nom" name="nom" maxlength="100" required>
        </div>
        <div class="form-actions">
            <button class="button" type="submit">Ajouter la classe</button>
            <a class="button button--quiet" href="listes_classes.php">Voir les classes</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
