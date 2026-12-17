<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_pr', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id > 0) {
        if ($action === 'supprimer') {
            $stmt = $connexion->prepare('DELETE FROM profs WHERE id_pr = ? AND pf_deleted = 1');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Professeur supprimé définitivement.";
        } else {
            $stmt = $connexion->prepare('UPDATE profs SET pf_deleted = 0 WHERE id_pr = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Professeur restauré avec succès.";
        }
    }
    header('Location: corbeille_prof.php');
    exit;
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$stmt =$connexion->prepare('SELECT * FROM profs WHERE pf_deleted = 1');
$stmt->execute();
$profs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$section = 'trash';
$pageTitle = 'Corbeille';
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1>Corbeille</h1>
        <p><?= count($profs) ?> <?= count($profs) === 1 ? 'professeur supprimé' : 'professeurs supprimés' ?></p>
    </div>
    <a class="button button--quiet" href="listes_des_prof.php">Liste des professeurs</a>
</header>
<h1>Corbeille des professeurs</h1>
<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
<div class="panel table-panel">
    <table class="data-table">
        <thead>
            <tr>
                 <th scope="col">Professeur</th>
                 <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$profs): ?>
                <tr><td class="empty-cell" colspan="2">La corbeille est vide.</td></tr>
            <?php endif; ?>
            <?php foreach ($profs as $prof): ?>
                <tr>
                    <td><?= htmlspecialchars($prof['nom']) ?>
                <?= htmlspecialchars($prof['prenom']) ?></td>
                    <td class="cell-actions">
                        <div class="table-actions">
                            <form method="post" class="table-actions">
                                <input type="hidden" name="id_pr" value="<?= (int)$prof['id_pr'] ?>">
                                <button class="button button--quiet button--small" type="submit" name="action" value="restaurer">Restaurer</button>
                                <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$prof['id_pr'] ?>&corbeille=1">Supprimer</a>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>







