<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$id_md = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT * FROM modules WHERE id_md = ? AND md_deleted = 0');
$stmt->execute([$id_md]);
$modules = $stmt->fetch();

if (!$modules) {
    header('Location: liste_modules.php');
    exit;
}
$nom = $modules['nom'];
$id_cls = $modules['id_cls'] === null ? null : (int)$modules['id_cls'];
$id_pr = $modules['id_pr'] === null ? null : (int)$modules['id_pr'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $id_cls = filter_input(INPUT_POST, 'id_cls', FILTER_VALIDATE_INT);
    $id_pr = filter_input(INPUT_POST, 'id_pr', FILTER_VALIDATE_INT);
    if ($nom === '' || !$id_cls || $id_cls < 1 || !$id_pr || $id_pr < 1) {
        $erreur = "Tous les champs sont obligatoires.";
    } else {
        try {
            $stmt = $connexion->prepare('UPDATE modules SET nom = ?, id_cls = ?, id_pr = ? WHERE id_md = ?');
            $stmt->execute([$nom, $id_cls, $id_pr, $id_md]);
            $_SESSION['flash'] = "Module modifié avec succès.";
            header('Location: liste_modules.php');
            exit;
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Ce module existe déjà." : "Impossible de modifier le module.";
        }
    }
}

$classes = $connexion->query('SELECT id_cls, nom FROM classes WHERE class_deleted = 0 ORDER BY nom')->fetchAll();
$profs = $connexion->query('SELECT id_pr, nom, prenom FROM profs WHERE pf_deleted = 0 ORDER BY nom')->fetchAll();

$section = 'modules';
$pageTitle = 'Modifier le module';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Modifier le module</h1></header>
<div class="panel form-panel">
<?php if ($erreur): ?>
    <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<form method="post">
    <div class="form-fields form-fields--columns">
        <div class="field">
            <label for="nom">Nom du module</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" required>
        </div>
        <div class="field">
            <label for="id_cls">Classe</label>
            <select id="id_cls" name="id_cls" required>
                <option value="">Aucune classe</option>
                <?php foreach ($classes as $classe): ?>
                    <option value="<?= (int)$classe['id_cls'] ?>" <?= (int)$classe['id_cls'] === (int)$id_cls ? 'selected' : '' ?>>
                        <?= htmlspecialchars($classe['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="id_pr">Professeur</label>
            <select id="id_pr" name="id_pr" required>
                <option value="">Aucun professeur</option>
                <?php foreach ($profs as $prof): ?>
                    <option value="<?= (int)$prof['id_pr'] ?>" <?= (int)$prof['id_pr'] === (int)$id_pr ? 'selected' : '' ?>>
                        <?= htmlspecialchars($prof['nom'] . ' ' . $prof['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-actions">
        <button class="button" type="submit">Modifier</button>
        <a class="button button--quiet" href="liste_modules.php">Annuler</a>
    </div>
</form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>



