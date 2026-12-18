<?php

require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$search = trim($_GET['q'] ?? '');
$classeFilter = trim($_GET['classe'] ?? '');

$where = ['e.deleted = 0'];
$params = [];

if ($search !== '') {
    $where[] = '(e.nom LIKE :q1 OR e.prenom LIKE :q2 OR e.email LIKE :q3)';
    $like = '%' . $search . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
}

if ($classeFilter === 'none') {
    $where[] = 'c.id_cls IS NULL';
} elseif ($classeFilter !== '' && ctype_digit($classeFilter) && (int)$classeFilter > 0) {
    $where[] = 'c.id_cls = :classe_id';
    $params[':classe_id'] = (int)$classeFilter;
}

$whereSql = implode(' AND ', $where);

$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;

$countStmt = $connexion->prepare(
    "SELECT COUNT(*)
     FROM etudiants e
     LEFT JOIN classes c ON e.class_id = c.id_cls AND c.class_deleted = 0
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

$stmt = $connexion->prepare(
    "SELECT e.id, e.nom, e.prenom, e.email, c.nom AS classe_nom
     FROM etudiants e
     LEFT JOIN classes c ON e.class_id = c.id_cls AND c.class_deleted = 0
     WHERE $whereSql
     ORDER BY e.nom, e.prenom
     LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$etudiants = $stmt->fetchAll();

$classesList = $connexion->query("SELECT id_cls, nom FROM classes WHERE class_deleted = 0 ORDER BY nom")->fetchAll();
$hasFilter = ($search !== '' || $classeFilter !== '');
$queryBase = array_filter(['q' => $search, 'classe' => $classeFilter], static fn($v) => $v !== '');
$pageUrl = static function (int $p) use ($queryBase): string {
    return '?' . http_build_query($queryBase + ['page' => $p]);
};

$section = 'students';
$pageTitle = 'Étudiants';
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1>Étudiants</h1>
        <p><?= count($etudiants) ?> <?= count($etudiants) === 1 ? 'étudiant inscrit' : 'étudiants inscrits' ?></p>
       
    </div>
    <a class="button" href="formulaire.php"><span aria-hidden="true">+</span> Nouvelle inscription</a>
    <a class="button" href="corbeille.php"><snap aria-hidden="true">🗑️</snap>Corbeille</a>
</header>

<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<form class="panel filter-bar" method="get" action="listes_des_etudiants.php" role="search">
    <div class="filter-field">
        <label for="search-etudiants">Rechercher</label>
        <input type="search" id="search-etudiants" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Nom, prénom ou e-mail…">
    </div>
    <div class="filter-field filter-field--select">
        <label for="filter-classe">Classe</label>
        <select id="filter-classe" name="classe">
            <option value="">Toutes les classes</option>
            <option value="none" <?= $classeFilter === 'none' ? 'selected' : '' ?>>Non assigné</option>
            <?php foreach ($classesList as $cls): ?>
                <option value="<?= (int)$cls['id_cls'] ?>" <?= $classeFilter === (string)$cls['id_cls'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cls['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-actions">
        <button class="button" type="submit">Filtrer</button>
        <?php if ($hasFilter): ?>
            <a class="button button--quiet" href="listes_des_etudiants.php">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<div class="panel table-panel">
    <table class="data-table" aria-label="Étudiants">
        <thead>
            <tr>
                <th scope="col">Étudiant</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Classe</th>
                <th scope="col" colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$etudiants): ?>
                <tr><td class="empty-cell" colspan="5"><?= $hasFilter ? 'Aucun étudiant ne correspond à votre recherche.' : 'Aucun étudiant inscrit.' ?></td></tr>
            <?php endif; ?>
            <?php foreach ($etudiants as $etudiant): ?>
                <tr>
                    <td>
                        <span class="identity-name"><?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></span>
                        <span class="identity-id">#<?= (int)$etudiant['id'] ?></span>
                    </td>
                    <td class="cell-email"><?= htmlspecialchars($etudiant['email']) ?></td>
                    <td class="cell-class">
                        <?php if ($etudiant['classe_nom'] !== null): ?>
                            <span class="class-label"><?= htmlspecialchars($etudiant['classe_nom']) ?></span>
                        <?php else: ?>
                            <span class="no-class">Non assigné</span>
                        <?php endif; ?>
                    </td>
                    <td class="cell-actions">
                        <div class="table-actions">
                            <a class="button button--quiet button--small" href="modifier.php?id=<?= (int)$etudiant['id'] ?>">Modifier</a>
                               
                        </div>
                    </td>
                    <td class="cell-actions">
                        <div class="table-actions">
                            <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$etudiant['id'] ?>">Supprimer</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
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
 <p><?= $total ?> <?= $total === 1 ? 'étudiant inscrit' : 'étudiants inscrits' ?></p>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
