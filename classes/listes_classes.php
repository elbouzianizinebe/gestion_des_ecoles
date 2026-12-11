<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_cls', FILTER_VALIDATE_INT);
    if ($id > 0) {
        $stmt = $connexion->prepare('UPDATE classes SET class_deleted = 1 WHERE id_cls = ?');
        $stmt->execute([$id]);
    }
    header('Location: listes_classes.php');
    exit;
}

$classes = $connexion->query(
    'SELECT c.id_cls, c.nom, COUNT(e.id) AS nombre_etudiants
     FROM classes c
     LEFT JOIN etudiants e ON e.class_id = c.id_cls AND e.deleted = 0
     WHERE c.class_deleted = 0
     GROUP BY c.id_cls, c.nom
     ORDER BY c.nom'
)->fetchAll();

$section = 'classes';
$pageTitle = 'Classes';
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1>Classes</h1>
        <p><?= count($classes) ?> <?= count($classes) === 0 ? 'classe' : 'classes' ?></p>
    </div>
    <a class="button" href="classes.php"><span aria-hidden="true">+</span> Ajouter une classe</a>
    <a class="button" href="corbeille_classes.php"><span aria-hidden="true">🗑️</span> Corbeille</a>
</header>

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
                <tr><td class="empty-cell" colspan="3">Aucune classe pour le moment.</td></tr>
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
                           <form method="post" action="listes_classes.php">
                                <input type="hidden" name="id_cls" value="<?= (int)$classe['id_cls'] ?>">
                                <button class="button button--danger button--small" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
