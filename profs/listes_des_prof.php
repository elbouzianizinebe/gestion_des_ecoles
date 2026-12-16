<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

 if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_pr', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $connexion->prepare('UPDATE profs SET pf_deleted = 1 WHERE id_pr = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = "Professeur supprimé avec succès.";
    }
    header('Location: listes_des_prof.php');
    exit;
}

$parPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $parPage;

$total = (int)$connexion->query("SELECT COUNT(*) FROM profs WHERE pf_deleted = 0")->fetchColumn();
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
    WHERE p.pf_deleted = 0
    GROUP BY p.id_pr, p.nom, p.prenom, p.email
    ORDER BY p.nom, p.prenom
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$profs = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
<div class="panel table-panel">
    <table class="data-table" aria-label="Professeurs">
        <thead>
            <tr>
                <th scope="col">Professeur</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">module</th>
                <th scope="col">Actions</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$profs): ?>
                <tr>
                    <td class="empty-cell" colspan="5">Aucun professeur enregistré.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($profs as $prof): ?>
                    <tr>
                        <td><?= htmlspecialchars($prof['nom']) ?>
                    <?= htmlspecialchars($prof['prenom']) ?>
                </td>
                        <td><?= htmlspecialchars($prof['email']) ?></td>
                        <td><?= htmlspecialchars($prof['module_nom'] ?? '') ?></td>
                        <td>
                            <a href="modifier_prof.php?id=<?= $prof['id'] ?>">Modifier</a>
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
        <a href="?page=<?= $page - 1 ?>">Précédent</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <a href="?page=<?= $i ?>" <?= $i === $page ? 'class="active"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $nbPages): ?>
        <a href="?page=<?= $page + 1 ?>">Suivant</a>
    <?php endif; ?>
</nav>
<p><?= $total ?> <?= $total === 1 ? 'professeur enregistré' : 'professeurs enregistrés' ?></p>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>







