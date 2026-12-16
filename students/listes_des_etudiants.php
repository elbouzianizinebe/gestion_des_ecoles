<?php

require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;


$total = (int)$connexion->query("SELECT COUNT(*) FROM etudiants WHERE deleted = 0")->fetchColumn();
$nbPages = max(1, (int)ceil($total / $parPage));

if ($page > $nbPages) {
    $page = $nbPages;
    $offset = ($page - 1) * $parPage;
}

$stmt = $connexion->prepare(
    "SELECT e.id, e.nom, e.prenom, e.email, c.nom AS classe_nom
     FROM etudiants e
     LEFT JOIN classes c ON e.class_id = c.id_cls
     WHERE e.deleted = 0
     ORDER BY e.nom, e.prenom
     LIMIT :limit OFFSET :offset"
);
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$etudiants = $stmt->fetchAll();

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
</header>

<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<div class="panel table-panel">
    <table class="data-table" aria-label="Étudiants">
        <thead>
            <tr>
                <th scope="col">Étudiant</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Classe</th>
                <th scope="col">Actions</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$etudiants): ?>
                <tr><td class="empty-cell" colspan="5">Aucun étudiant inscrit.</td></tr>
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
        <a href="?page=<?= $page - 1 ?>">Précédent</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <a href="?page=<?= $i ?>" <?= $i === $page ? 'class="active"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>

    <?php if ($page < $nbPages): ?>
        <a href="?page=<?= $page + 1 ?>">Suivant</a>
    <?php endif; ?>
</nav>
 <p><?= $total ?> <?= $total === 1 ? 'étudiant inscrit' : 'étudiants inscrits' ?></p>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
