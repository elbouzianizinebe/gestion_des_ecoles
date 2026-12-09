<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id > 0) {
        $stmt = $connexion->prepare('
  UPDATE modules SET md_deleted = 0 WHERE id_md = ?');
        $stmt->execute([$id]);
    }
    header('Location: corbeille_modules.php');
    exit;
}

$stmt =$connexion->prepare('SELECT * FROM modules WHERE md_deleted = 1');
$stmt->execute();
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$section = 'trash';
$pageTitle = 'Corbeille';
require __DIR__ . '/../includes/layout.php';


?>
<head class="page-header">
    <div>
        <h1>Corbeille</h1>
        <p><?= count($modules) ?> <?= count($modules) === 1 ? 'module supprimé' : 'modules supprimés' ?></p>
    </div>
    <a class="button button--quiet" href="liste_modules.php">Liste des modules</a>
</head>
<h1>Corbeille des modules</h1>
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
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= (int)$module['id_md'] ?>">
                            <button class="button button--quiet button--small" type="submit">Restaurer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>



