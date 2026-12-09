<?php

require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_md', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $connexion->prepare('UPDATE modules SET md_deleted = 1 WHERE id_md = ?');
        $stmt->execute([$id]);
    }
    header('Location: liste_modules.php');
    exit;
}


$etudiants = $connexion->query(
    "SELECT e.id, e.nom, e.prenom, e.email, c.nom AS classe_nom
     FROM etudiants e
     LEFT JOIN classes c ON e.class_id = c.id_cls
     WHERE e.deleted = 0"
)->fetchAll();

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
                        <div class="table-actions"></div>
                            <form method="post" action="Supprimer.php">
                                <input type="hidden" name="id" value="<?= (int)$etudiant['id'] ?>">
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
