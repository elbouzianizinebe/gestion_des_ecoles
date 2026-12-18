<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$corbeille = isset($_GET['corbeille']);
$retour = $corbeille ? '../corbeille.php?type=module' : 'liste_modules.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: ' . $retour);
    exit;
}

$deleted = $corbeille ? 1 : 0;
$stmt = $connexion->prepare('SELECT id_md, nom FROM modules WHERE id_md = ? AND md_deleted = ?');
$stmt->execute([$id, $deleted]);
$module = $stmt->fetch();

if (!$module) {
    header('Location: ' . $retour);
    exit;
}

$section = $corbeille ? 'trash' : 'modules';
$pageTitle = 'Confirmer la suppression';
$parentLink = !$corbeille;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Confirmer la suppression</h1></header>

<div class="panel form-panel form-panel--short">
    <p>Voulez-vous vraiment supprimer <?= $corbeille ? 'définitivement ' : '' ?><?= htmlspecialchars($module['nom']) ?> ?</p>
    <form method="post" action="<?= $retour ?>">
        <input type="hidden" name="<?= $corbeille ? 'id' : 'id_md' ?>" value="<?= (int)$module['id_md'] ?>">
        <?php if ($corbeille): ?>
            <input type="hidden" name="action" value="supprimer">
        <?php endif; ?>
        <div class="form-actions">
            <button class="button button--danger" type="submit">Oui, supprimer</button>
            <a class="button button--quiet" href="<?= $retour ?>">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
