<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_md', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        try {
            $connexion->exec("ALTER TABLE modules ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL");
        } catch (PDOException $e) {}
        $stmt = $connexion->prepare('UPDATE modules SET md_deleted = 1, deleted_at = NOW() WHERE id_md = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = "Module supprimé avec succès.";
    }
    header('Location: liste_modules.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
$classeFilter = trim($_GET['classe'] ?? '');
$profFilter = trim($_GET['prof'] ?? '');

$where = ['m.md_deleted = 0'];
$params = [];

if ($search !== '') {
    $where[] = 'm.nom LIKE :q';
    $params[':q'] = '%' . $search . '%';
}

if ($classeFilter === 'none') {
    $where[] = '(m.id_cls IS NULL OR c.class_deleted = 1)';
} elseif ($classeFilter !== '' && ctype_digit($classeFilter) && (int)$classeFilter > 0) {
    $where[] = '(m.id_cls = :classe_id AND c.class_deleted = 0)';
    $params[':classe_id'] = (int)$classeFilter;
}

if ($profFilter === 'none') {
    $xwhere[] = '(m.id_pr IS NULL OR p.pf_deleted = 1)';
} elseif ($profFilter !== '' && ctype_digit($profFilter) && (int)$profFilter > 0) {
    $where[] = '(m.id_pr = :prof_id AND p.pf_deleted = 0)';
    $params[':prof_id'] = (int)$profFilter;
}

$whereSql = implode(' AND ', $where);

$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;

$countStmt = $connexion->prepare(
    "SELECT COUNT(*)
     FROM modules m
     LEFT JOIN classes c ON c.id_cls = m.id_cls
     LEFT JOIN profs p ON p.id_pr = m.id_pr
     WHERE $whereSql"
);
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

$stmt = $connexion->prepare("SELECT m.id_md,
       m.nom        AS nom,
       c.nom        AS classe,
       p.prenom     AS prof,
       p.nom        AS nom_prof
FROM modules m
LEFT JOIN classes c ON c.id_cls = m.id_cls AND c.class_deleted = 0
LEFT JOIN profs   p ON p.id_pr  = m.id_pr  AND p.pf_deleted = 0
WHERE $whereSql
ORDER BY m.nom
LIMIT :limit OFFSET :offset");
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$classesList = $connexion->query("SELECT id_cls, nom FROM classes WHERE class_deleted = 0 ORDER BY nom")->fetchAll();
$profsList = $connexion->query("SELECT id_pr, nom, prenom FROM profs WHERE pf_deleted = 0 ORDER BY nom, prenom")->fetchAll();
$hasFilter = ($search !== '' || $classeFilter !== '' || $profFilter !== '');
$queryBase = array_filter(['q' => $search, 'classe' => $classeFilter, 'prof' => $profFilter], static fn($v) => $v !== '');
$pageUrl = static function (int $p) use ($queryBase): string {
    return '?' . http_build_query($queryBase + ['page' => $p]);
};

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
<form class="panel filter-bar" method="get" action="liste_modules.php" role="search">
    <div class="filter-field">
        <label for="search-modules">Rechercher</label>
        <input type="search" id="search-modules" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Nom du module…">
    </div>
    <div class="filter-field filter-field--select">
        <label for="filter-classe">Classe</label>
        <select id="filter-classe" name="classe">
            <option value="">Toutes les classes</option>
            <option value="none" <?= $classeFilter === 'none' ? 'selected' : '' ?>>Sans classe</option>
            <?php foreach ($classesList as $cls): ?>
                <option value="<?= (int)$cls['id_cls'] ?>" <?= $classeFilter === (string)$cls['id_cls'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cls['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-field filter-field--select">
        <label for="filter-prof">Professeur</label>
        <select id="filter-prof" name="prof">
            <option value="">Tous les professeurs</option>
            <option value="none" <?= $profFilter === 'none' ? 'selected' : '' ?>>Sans professeur</option>
            <?php foreach ($profsList as $pr): ?>
                <option value="<?= (int)$pr['id_pr'] ?>" <?= $profFilter === (string)$pr['id_pr'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($pr['prenom'] . ' ' . $pr['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-actions">
        <button class="button" type="submit">Filtrer</button>
        <?php if ($hasFilter): ?>
            <a class="button button--quiet" href="liste_modules.php">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<div class="panel table-panel">
    <table class="data-table" aria-label="Modules">
        <thead>
            <tr>
                <th>module</th>
                <th>classe</th>
                <th>prof</th>
                <th scope="col" colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$modules): ?>
                <tr>
                    <td class="empty-cell" colspan="5"><?= $hasFilter ? 'Aucun module ne correspond à votre recherche.' : 'Aucun module pour le moment.' ?></td>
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
        <a href="<?= htmlspecialchars($pageUrl($page - 1)) ?>">Précédent</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <a href="<?= htmlspecialchars($pageUrl($i)) ?>" <?= $i === $page ? 'class="active"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $nbPages): ?>
        <a href="<?= htmlspecialchars($pageUrl($page + 1)) ?>">Suivant</a>
    <?php endif; ?>
</nav>
<p><?= $total ?> <?= $total === 1 ? 'module' : 'modules' ?></p>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
