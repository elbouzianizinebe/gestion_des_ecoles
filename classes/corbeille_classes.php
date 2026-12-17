<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_cls', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id > 0) {
        if ($action === 'supprimer') {
            $stmt = $connexion->prepare('DELETE FROM classes WHERE id_cls = ? AND class_deleted = 1');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Classe supprimée définitivement.";
        } else {
            $stmt = $connexion->prepare('UPDATE classes SET class_deleted = 0 WHERE id_cls = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Classe restaurée avec succès.";
        }
    }
    header('Location: corbeille_classes.php');
    exit;
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$classes = $connexion->query(
    'SELECT id_cls,nom 
     FROM classes
     WHERE class_deleted = 1'
)->fetchAll();


$section = 'trash';
$pageTitle = 'Corbeille';
require __DIR__ . '/../includes/layout.php';


?>
<header class="page-header">
    <div>
        <h1>Corbeille</h1>
        <p><?= count($classes) ?> <?= count($classes) === 1 ? 'classe supprimée' : 'classes supprimées' ?></p>
    </div>
    <a class="button button--quiet" href="listes_classes.php">Liste des classes</a>
</header>
<h1>Corbeille des classes</h1>

<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
<button type="recherch"
<div class="panel table-panel">
    <table class="data-table">
        <thead>
            <tr><th scope="col">Classe</th><th scope="col">Action</th></tr>
        </thead>
        <tbody>
            <?php if (!$classes): ?>
                <tr><td class="empty-cell" colspan="2">La corbeille est vide.</td></tr>
            <?php endif; ?>
            <?php foreach ($classes as $classe): ?>
                <tr>
                    <td><?= htmlspecialchars($classe['nom']) ?></td>
                    <td class="cell-actions">
                        <div class="table-actions">
                            <form method="post" class="table-actions">
                                <input type="hidden" name="id_cls" value="<?= (int)$classe['id_cls'] ?>">
                                <button class="button button--quiet button--small" type="submit" name="action" value="restaurer">Restaurer</button>
                                <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$classe['id_cls'] ?>&corbeille=1">Supprimer</a>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>