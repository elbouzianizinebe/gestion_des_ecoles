<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$corbeille = isset($_GET['corbeille']);
$retour = $corbeille ? '../corbeille.php?type=prof' : 'listes_des_prof.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: ' . $retour);
    exit;
}

$deleted = $corbeille ? 1 : 0;
$stmt = $connexion->prepare('SELECT id_pr, nom, prenom FROM profs WHERE id_pr = ? AND pf_deleted = ?');
$stmt->execute([$id, $deleted]);
$prof = $stmt->fetch();

if (!$prof) {
    header('Location: ' . $retour);
    exit;
}

$section = $corbeille ? 'trash' : 'profs';
$pageTitle = 'Confirmer la suppression';
$parentLink = !$corbeille;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Confirmer la suppression</h1></header>

<div class="panel form-panel form-panel--short">
    <p>Voulez-vous vraiment supprimer <?= $corbeille ? 'définitivement ' : '' ?><?= htmlspecialchars($prof['prenom'] . ' ' . $prof['nom']) ?> ?</p>
    <form method="post" action="<?= $retour ?>">
        <input type="hidden" name="id_pr" value="<?= (int)$prof['id_pr'] ?>">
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
