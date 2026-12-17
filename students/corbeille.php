<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id > 0) {
        if ($action === 'supprimer') {
            $stmt = $connexion->prepare('DELETE FROM etudiants WHERE id = ? AND deleted = 1');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Étudiant supprimé définitivement.";
        } else {
            $stmt = $connexion->prepare('UPDATE etudiants SET deleted = 0 WHERE id = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = "Étudiant restauré avec succès.";
        }
    }
    header('Location: corbeille.php');
    exit;
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$etudiants = $connexion->query(
    'SELECT e.id, e.nom, e.prenom, e.email, c.nom AS classe_nom
     FROM etudiants e
     LEFT JOIN classes c ON e.class_id = c.id_cls
     WHERE e.deleted = 1'
)->fetchAll();

$section = 'trash';
$pageTitle = 'Corbeille';
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1>Corbeille</h1>
        <p><?= count($etudiants) ?> <?= count($etudiants) === 1 ? 'étudiant supprimé' : 'étudiants supprimés' ?></p>
    </div>
    <a class="button button--quiet" href="listes_des_etudiants.php">Liste des étudiants</a>
</header>

<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<div class="panel table-panel">
    <table class="data-table" aria-label="Étudiants dans la corbeille">
        <thead>
            <tr>
                <th scope="col">Étudiant</th>
                <th scope="col">Adresse e-mail</th>
                 <th scope="col">Classe</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$etudiants): ?>
                <tr><td class="empty-cell" colspan="4">La corbeille est vide.</td></tr>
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
                            <form method="post" action="corbeille.php" class="table-actions">
                                <input type="hidden" name="id" value="<?= (int)$etudiant['id'] ?>">
                                <button class="button button--quiet button--small" type="submit" name="action" value="restaurer">Restaurer</button>
                                <a class="button button--danger button--small" href="confirmer_suppression.php?id=<?= (int)$etudiant['id'] ?>&corbeille=1">Supprimer</a>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
