<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_md', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $connexion->prepare('UPDATE modules SET md_deleted = 1 WHERE id_md = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = "Module supprimé avec succès.";
    }
    header('Location: liste_modules.php');
    exit;
}

$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;

$total = (int)$connexion->query("SELECT COUNT(*) FROM modules WHERE md_deleted = 0")->fetchColumn();
$nbPages = max(1, (int)ceil($total / $parPage));

if ($page > $nbPages) {
    $page = $nbPages;
    $offset = ($page - 1) * $parPage;
}

$stmt = $connexion->prepare('SELECT m.id_md,
       m.nom        AS nom,
       c.nom        AS classe,
       p.prenom     AS prof,
       p.nom        AS nom_prof
FROM modules m
LEFT JOIN classes c ON c.id_cls = m.id_cls AND c.class_deleted = 0
LEFT JOIN profs   p ON p.id_pr  = m.id_pr  AND p.pf_deleted = 0
WHERE m.md_deleted = 0
ORDER BY m.nom
LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$section = 'modules';
$pageTitle = 'Modules';
require __DIR__ . '/../includes/layout.php';
?>

<header class="page-header">
    <div>
        <h1>Modules</h1>
        <p><?= count($modules) ?> <?= count($modules) === 1 ? 'module' : 'modules' ?></p>
    </div>
    <a class="button" href="creer_modules.php"><span aria-hidden="true">+</span> Ajouter un module</a>
    <a class="button" href="corbeille_modules.php"><span aria-hidden="true">🗑️</span> Corbeille</a>
</header>
<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
<div class="panel table-panel">
    <table class="data-table" aria-label="Modules">
        <thead>
            <tr>
                <th>module</th>
                <th>classe</th>
                <th>prof</th>
                <th>action</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$modules): ?>
                <tr>
                    <td class="empty-cell" colspan="5">Aucun module pour le moment.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($modules as $module): ?>
                    <tr>
                        <td><?= htmlspecialchars($module['nom']) ?></td>
                        <td><?= htmlspecialchars($module['classe'] ?? '—') ?></td>
                        <td><?= htmlspecialchars(trim(($module['prof'] ?? '') . ' ' . ($module['nom_prof'] ?? '')) ?: '—') ?></td>
                        <td class="cell-actions">
                            <div class="table-actions">
                                <a class="button button--quiet button--small" href="modifier_modules.php?id=<?= (int)$module['id_md'] ?>">Modifier</a>

                            </div>
                        </td>
                        <td class="cell-actions">
                            <div class="table-actions">
                                <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$module['id_md'] ?>">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<nav class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">Précédent</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <a href="?page=<?= $i ?>" <?= $i === $page ? 'class="active"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $nbPages): ?>
        <a href="?page=<?= $page + 1 ?>">Suivant</a>
    <?php endif; ?>
</nav>
<p><?= $total ?> <?= $total === 1 ? 'module' : 'modules' ?></p>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>