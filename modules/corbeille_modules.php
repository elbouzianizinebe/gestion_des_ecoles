<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id > 0) {
        if ($action === 'supprimer') {
            $stmt = $connexion->prepare('DELETE FROM modules WHERE id_md = ? AND md_deleted = 1');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Module supprimé définitivement.";
        } else {
            $stmt = $connexion->prepare('UPDATE modules SET md_deleted = 0 WHERE id_md = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Module restauré avec succès.";
        }
    }
    header('Location: corbeille_modules.php');
    exit;
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$stmt =$connexion->prepare('SELECT * FROM modules WHERE md_deleted = 1');
$stmt->execute();
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$section = 'trash';
$pageTitle = 'Corbeille';
require __DIR__ . '/../includes/layout.php';


?>
<header class="page-header">
    <div>
        <h1>Corbeille</h1>
        <p><?= count($modules) ?> <?= count($modules) === 1 ? 'module supprimé' : 'modules supprimés' ?></p>
    </div>
    <a class="button button--quiet" href="liste_modules.php">Liste des modules</a>
</header>
<h1>Corbeille des modules</h1>
<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
<div class="panel table-panel">
    <table class="data-table">
        <thead>
            <tr><th scope="col">Module</th><th scope="col">Action</th></tr>
        </thead>
        <tbody>
            <?php if (!$modules): ?>
                <tr><td class="empty-cell" colspan="2">La corbeille est vide.</td></tr>
            <?php endif; ?>
            <?php foreach ($modules as $module): ?>
                <tr>
                    <td><?= htmlspecialchars($module['nom']) ?></td>
                    <td class="cell-actions">
                        <div class="table-actions">
                            <form method="post" class="table-actions">
                                <input type="hidden" name="id" value="<?= (int)$module['id_md'] ?>">
                                <button class="button button--quiet button--small" type="submit" name="action" value="restaurer">Restaurer</button>
                                <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$module['id_md'] ?>&corbeille=1">Supprimer</a>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>



