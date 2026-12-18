<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

 if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_pr', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        try {
            $connexion->exec("ALTER TABLE profs ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL");
        } catch (PDOException $e) {}
        $stmt = $connexion->prepare('UPDATE profs SET pf_deleted = 1, deleted_at = NOW() WHERE id_pr = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = "Professeur supprimé avec succès.";
    }
    header('Location: listes_des_prof.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
$moduleFilter = trim($_GET['module'] ?? '');

$where = ['p.pf_deleted = 0'];
$params = [];

if ($search !== '') {
    $where[] = '(p.nom LIKE :q1 OR p.prenom LIKE :q2 OR p.email LIKE :q3 OR EXISTS (SELECT 1 FROM modules ms WHERE ms.id_pr = p.id_pr AND ms.md_deleted = 0 AND ms.nom LIKE :q4))';
    $like = '%' . $search . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
    $params[':q4'] = $like;
}

if ($moduleFilter === 'none') {
    $where[] = 'NOT EXISTS (SELECT 1 FROM modules m2 WHERE m2.id_pr = p.id_pr AND m2.md_deleted = 0)';
} elseif ($moduleFilter !== '' && ctype_digit($moduleFilter) && (int)$moduleFilter > 0) {
    $where[] = 'EXISTS (SELECT 1 FROM modules m2 WHERE m2.id_pr = p.id_pr AND m2.md_deleted = 0 AND m2.id_md = :module_id)';
    $params[':module_id'] = (int)$moduleFilter;
}

$whereSql = implode(' AND ', $where);

$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;

$countStmt = $connexion->prepare("SELECT COUNT(*) FROM profs p WHERE $whereSql");
foreach ($params as $key => $val) {
    $countStmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$countStmt->execute();
$total = (int)$countStmt->fetchColumn();
$nbPages = max(1, (int)ceil($total / $parPage));

if ($page > $nbPages) {
    $page = $nbPages;
    $offset = ($page - 1) * $parPage;
}

$stmt = $connexion->prepare("
 SELECT p.id_pr AS id, p.nom, p.prenom, p.email,
    GROUP_CONCAT(m.nom SEPARATOR ', ') AS module_nom
    FROM profs p
    LEFT JOIN modules m ON m.id_pr = p.id_pr AND m.md_deleted = 0
    WHERE $whereSql
    GROUP BY p.id_pr, p.nom, p.prenom, p.email
    ORDER BY p.nom, p.prenom
    LIMIT :limit OFFSET :offset
");
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$profs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$modulesList = $connexion->query("SELECT id_md, nom FROM modules WHERE md_deleted = 0 ORDER BY nom")->fetchAll();
$hasFilter = ($search !== '' || $moduleFilter !== '');
$queryBase = array_filter(['q' => $search, 'module' => $moduleFilter], static fn($v) => $v !== '');
$pageUrl = static function (int $p) use ($queryBase): string {
    return '?' . http_build_query($queryBase + ['page' => $p]);
};
$section = 'profs';
$pageTitle ='professeurs';
require __DIR__ . '/../includes/layout.php';

?>

<header class="page-header">
<div>
        <h1>Professeurs</h1>
        <p><?= count($profs) ?> <?= count($profs) === 1 ? 'professeur enregistré' : 'professeurs enregistrés' ?></p>
    </div>
    <a class="button" href="ajout_prof.php"><span aria-hidden="true">+</span> Nouveau professeur</a>
    <a class="button" href="corbeille_prof.php"><span aria-hidden="true">🗑️</span>Corbeille</a>
</header>
<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
<form class="panel filter-bar" method="get" action="listes_des_prof.php" role="search">
    <div class="filter-field">
        <label for="search-profs">Rechercher</label>
        <input type="search" id="search-profs" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Nom, prénom, e-mail ou module…">
    </div>
    <div class="filter-field filter-field--select">
        <label for="filter-module">Module</label>
        <select id="filter-module" name="module">
            <option value="">Tous les modules</option>
            <option value="none" <?= $moduleFilter === 'none' ? 'selected' : '' ?>>Sans module</option>
            <?php foreach ($modulesList as $mod): ?>
                <option value="<?= (int)$mod['id_md'] ?>" <?= $moduleFilter === (string)$mod['id_md'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($mod['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-actions">
        <button class="button" type="submit">Filtrer</button>
        <?php if ($hasFilter): ?>
            <a class="button button--quiet" href="listes_des_prof.php">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<div class="panel table-panel">
    <table class="data-table" aria-label="Professeurs" >
        <thead>
            <tr>
                <th scope="col">Professeur</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">module</th>
                <th scope="col" >Action</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$profs): ?>
                <tr>
                    <td class="empty-cell" colspan="5"><?= $hasFilter ? 'Aucun professeur ne correspond à votre recherche.' : 'Aucun professeur enregistré.' ?></td>
                </tr>
            <?php else: ?>
                <?php foreach ($profs as $prof): ?>
                    <tr>
                        <td><?= htmlspecialchars($prof['nom']) ?>
                    <?= htmlspecialchars($prof['prenom']) ?>
                </td>
                        <td><?= htmlspecialchars($prof['email']) ?></td>
                        <td><?= htmlspecialchars($prof['module_nom'] ?? '') ?></td>
                        <td class="cell-actions">
                            <div class="table-actions">
                                <a class="button button--quiet button--small" href="modifier_prof.php?id=<?= (int)$prof['id'] ?>">Modifier</a>
                            </div>
                        </td>
                 <td class="cell-actions">
                            <div class="table-actions">
                                <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$prof['id'] ?>">Supprimer</a>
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
        <a href="<?= htmlspecialchars($pageUrl($page - 1)) ?>">Précédent</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <a href="<?= htmlspecialchars($pageUrl($i)) ?>" <?= $i === $page ? 'class="active"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $nbPages): ?>
        <a href="<?= htmlspecialchars($pageUrl($page + 1)) ?>">Suivant</a>
    <?php endif; ?>
</nav>
<p><?= $total ?> <?= $total === 1 ? 'professeur enregistré' : 'professeurs enregistrés' ?></p>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>







