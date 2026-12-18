<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$search = trim($_GET['q'] ?? '');
$effectifFilter = trim($_GET['effectif'] ?? '');

$where = ['c.class_deleted = 0'];
$params = [];

if ($search !== '') {
    $where[] = 'c.nom LIKE :q';
    $params[':q'] = '%' . $search . '%';
}

if ($effectifFilter === 'with') {
    $where[] = 'EXISTS (SELECT 1 FROM etudiants e2 WHERE e2.class_id = c.id_cls AND e2.deleted = 0)';
} elseif ($effectifFilter === 'empty') {
    $where[] = 'NOT EXISTS (SELECT 1 FROM etudiants e2 WHERE e2.class_id = c.id_cls AND e2.deleted = 0)';
}

$whereSql = implode(' AND ', $where);

$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;

$countStmt = $connexion->prepare("SELECT COUNT(*) FROM classes c WHERE $whereSql");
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
$stmt = $connexion->prepare(
    "SELECT c.id_cls, c.nom, COUNT(e.id) AS nombre_etudiants
     FROM classes c
     LEFT JOIN etudiants e ON e.class_id = c.id_cls AND e.deleted = 0
     WHERE $whereSql
     GROUP BY c.id_cls, c.nom
     ORDER BY c.nom
     LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$classes = $stmt->fetchAll();

$hasFilter = ($search !== '' || $effectifFilter !== '');
$queryBase = array_filter(['q' => $search, 'effectif' => $effectifFilter], static fn($v) => $v !== '');
$pageUrl = static function (int $p) use ($queryBase): string {
    return '?' . http_build_query($queryBase + ['page' => $p]);
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_cls', FILTER_VALIDATE_INT);
    if ($id > 0) {
        try {
            $connexion->exec("ALTER TABLE classes ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL");
        } catch (PDOException $e) {}
        $stmt = $connexion->prepare('UPDATE classes SET class_deleted = 1, deleted_at = NOW() WHERE id_cls = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = "Classe supprimée avec succès.";
    }
    header('Location: listes_classes.php');
    exit;
}



$section = 'classes';
$pageTitle = 'Classes';
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1>Classes</h1>
        <p><?= count($classes) ?> <?= count($classes) === 1 ? 'classe' : 'classes' ?></p>
    </div>
    <a class="button" href="classes.php"><span aria-hidden="true">+</span> Ajouter une classe</a>
    <a class="button" href="corbeille_classes.php"><span aria-hidden="true">🗑️</span> Corbeille</a>
</header>

<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<form class="panel filter-bar" method="get" action="listes_classes.php" role="search">
    <div class="filter-field">
        <label for="search-classes">Rechercher</label>
        <input type="search" id="search-classes" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Nom de la classe…">
    </div>
    <div class="filter-field filter-field--select">
        <label for="filter-effectif">Effectif</label>
        <select id="filter-effectif" name="effectif">
            <option value="">Toutes les classes</option>
            <option value="with" <?= $effectifFilter === 'with' ? 'selected' : '' ?>>Avec étudiants</option>
            <option value="empty" <?= $effectifFilter === 'empty' ? 'selected' : '' ?>>Sans étudiants</option>
        </select>
    </div>
    <div class="filter-actions">
        <button class="button" type="submit">Filtrer</button>
        <?php if ($hasFilter): ?>
            <a class="button button--quiet" href="listes_classes.php">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<div class="panel table-panel">
    <table class="data-table" aria-label="Classes">
        <thead>
            <tr>
                <th scope="col">Classe</th>
                <th scope="col">Étudiants</th>
                <th scope="col" >Actions</th>
                <th scope="col">Action</th>
               
            </tr>
        </thead>
        <tbody>
            <?php if (!$classes): ?>
                <tr><td class="empty-cell" colspan="4"><?= $hasFilter ? 'Aucune classe ne correspond à votre recherche.' : 'Aucune classe pour le moment.' ?></td></tr>
            <?php endif; ?>
            <?php foreach ($classes as $classe): ?>
                <tr>
                    <td>
                        <span class="identity-name"><?= htmlspecialchars($classe['nom']) ?></span>
                        <span class="identity-id">#<?= (int)$classe['id_cls'] ?></span>
                    </td>
                    <td class="student-count"><?= (int)$classe['nombre_etudiants'] ?><span class="count-unit"> <?= (int)$classe['nombre_etudiants'] === 1 ? 'étudiant' : 'étudiants' ?></span></td>
                    <td class="cell-actions">
                        <div class="table-actions">
                           <a class="button button--quiet button--small" href="profil_classe.php?id=<?= (int)$classe['id_cls'] ?>">Profil</a>
                        </div>
                        <div class="table-actions">
                           <a class="button button--quiet button--small" href="modifier_classes.php?id=<?= (int)$classe['id_cls'] ?>">Modifier</a>
                        </div>
                    </td>
                       <td class="cell-actions">
                        <div class="table-actions">
                            <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$classe['id_cls'] ?>">Supprimer</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p><?= $total ?> <?= $total === 1 ? 'classe inscrit' : 'classes inscrits' ?></p>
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

<?php require __DIR__ . '/../includes/layout_end.php'; ?>
