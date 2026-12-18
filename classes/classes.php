<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$erreur = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
$ids_md = $_POST['id_md'] ?? [];
$ids_md = array_values(array_unique(array_filter(
    array_map('intval', (array)$ids_md),
    fn($id) => $id > 0
)));

    if ($nom === '') {
        $erreur = "Le nom de la classe est obligatoire.";
    } else {
        try {
            $connexion->beginTransaction();
            $stmt = $connexion->prepare("INSERT INTO classes (nom) VALUES (?)");
            $stmt->execute([$nom]);
            $newClassId = (int)$connexion->lastInsertId();
            if (!empty($ids_md)) {
    $placeholders = implode(',', array_fill(0, count($ids_md), '?'));
    $stmt = $connexion->prepare(
        "UPDATE modules SET id_cls = ? WHERE id_md IN ($placeholders) AND md_deleted = 0"
    );
    $stmt->execute(array_merge([$newClassId], $ids_md));
}

            $connexion->commit();
            $_SESSION['flash'] = "Classe ajoutée avec succès.";
            header('Location: listes_classes.php');
            exit;
        } catch (PDOException $e) {
            if ($connexion->inTransaction()) {
                $connexion->rollBack();
            }
            $erreur = ($e->errorInfo[1] ?? 0) === 1062 ? "Cette classe existe déjà." : "Impossible d'ajouter la classe.";
        }
    }
}

$modules = $connexion->query('SELECT id_md, nom FROM modules WHERE md_deleted = 0 ORDER BY nom')->fetchAll();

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
    <form method="post">
        <div class="field">
            <label for="nom">Nom de la classe</label>
            <input type="text" id="nom" name="nom" maxlength="100" required>
        </div><br>
        <div class="field">
            <label for="id_md">modules</label>
            <select id="id_md" name="id_md[]" multiple size="6">
                <option value="">Aucun module</option>
                <?php foreach ($modules as $module): ?>
                    <option value="<?= (int)$module['id_md'] ?>">
                        <?= htmlspecialchars($module['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small>Ctrl (Cmd) + clic pour choisir plus d'un.</small>
        </div>
        
        <div class="form-actions">
            <button class="button" type="submit">Ajouter la classe</button>
            <a class="button button--quiet" href="listes_classes.php">Voir les classes</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>