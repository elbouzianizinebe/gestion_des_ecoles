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

$modules = $connexion->query('SELECT id_md, nom, id_cls FROM modules WHERE md_deleted = 0 ORDER BY nom')->fetchAll();
$selectedModules = [];
foreach ($modules as $m) {
    if ((int)$m['id_cls'] === (int)$id) {
        $selectedModules[] = (int)$m['id_md'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $postedModules = $_POST['modules'] ?? [];
    $selectedModules = [];
    if (is_array($postedModules)) {
        foreach ($postedModules as $mid) {
            if ((int)$mid > 0) {
                $selectedModules[] = (int)$mid;
            }
        }
    }

    if ($nom === '') {
        $erreur = "Le nom de la classe est obligatoire.";
    } else {
        try {
            $connexion->beginTransaction();

            $stmt = $connexion->prepare('UPDATE classes SET nom = ? WHERE id_cls = ?');
            $stmt->execute([$nom, $id]);

            $stmt = $connexion->prepare('UPDATE modules SET id_cls = NULL WHERE id_cls = ?');
            $stmt->execute([$id]);

            if ($selectedModules) {
                $stmt = $connexion->prepare('UPDATE modules SET id_cls = ? WHERE id_md = ? AND md_deleted = 0');
                foreach ($selectedModules as $mid) {
                    $stmt->execute([$id, $mid]);
                }
            }

            $connexion->commit();
            $_SESSION['flash'] = "Classe modifiée avec succès.";
            header('Location: listes_classes.php');
            exit;
        } catch (PDOException $e) {
            if ($connexion->inTransaction()) {
                $connexion->rollBack();
            }
            $erreur = ($e->errorInfo[1] ?? 0) === 1062 ? "Cette classe existe déjà." : "Impossible de modifier la classe.";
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
        <div class="form-fields">
            <div class="field">
                <label for="nom">Nom de la classe</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" required>
            </div>
            <div class="field">
                <label>Modules de la classe</label>
                <?php if (!$modules): ?>
                    <p class="field-hint">Aucun module disponible.</p>
                <?php else: ?>
                    <div style="display: grid; gap: 8px; padding-top: 4px;">
                        <?php foreach ($modules as $module): ?>
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: 400; cursor: pointer;">
                                <input type="checkbox" name="modules[]" value="<?= (int)$module['id_md'] ?>"
                                       style="width: auto; min-height: auto;"
                                       <?= in_array((int)$module['id_md'], $selectedModules, true) ? 'checked' : '' ?>>
                                <span><?= htmlspecialchars($module['nom']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-actions">
            <button class="button" type="submit">Enregistrer</button>
            <a class="button button--quiet" href="listes_classes.php">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
