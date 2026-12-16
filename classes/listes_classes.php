<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;

$total = (int)$connexion->query("SELECT COUNT(*) FROM classes WHERE class_deleted = 0")->fetchColumn();
$nbPages = max(1, (int)ceil($total / $parPage));

if ($page > $nbPages) {
    $page = $nbPages;
    $offset = ($page - 1) * $parPage;
}
$stmt = $connexion->prepare(
    'SELECT c.id_cls, c.nom, COUNT(e.id) AS nombre_etudiants
     FROM classes c
     LEFT JOIN etudiants e ON e.class_id = c.id_cls AND e.deleted = 0
     WHERE c.class_deleted = 0
     GROUP BY c.id_cls, c.nom
     ORDER BY c.nom
    LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$classes = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_cls', FILTER_VALIDATE_INT);
    if ($id > 0) {
        $stmt = $connexion->prepare('UPDATE classes SET class_deleted = 1 WHERE id_cls = ?');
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

<div class="panel table-panel">
    <table class="data-table" aria-label="Classes">
        <thead>
            <tr>
                <th scope="col">Classe</th>
                <th scope="col">Étudiants</th>
                <th scope="col">Actions</th>
                 <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$classes): ?>
                <tr><td class="empty-cell" colspan="4">Aucune classe pour le moment.</td></tr>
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
        <a href="?page=<?= $page - 1 ?>">Précédent</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <a href="?page=<?= $i ?>" <?= $i === $page ? 'class="active"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
     <?php if ($page < $nbPages): ?>
        <a href="?page=<?= $page + 1 ?>">Suivant</a>
    <?php endif; ?>
</nav>

<?php require __DIR__ . '/../includes/layout_end.php'; ?>
