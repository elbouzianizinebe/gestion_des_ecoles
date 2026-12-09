<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

 if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_pr', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $connexion->prepare('UPDATE profs SET pf_deleted = 1 WHERE id_pr = ?');
        $stmt->execute([$id]);
    }
    header('Location: listes_des_prof.php');
    exit;
}

$stmt = $connexion->prepare("SELECT * FROM profs WHERE pf_deleted = 0");
$stmt->execute();
$profs = $stmt->fetchAll();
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
<div class="panel table-panel">
    <table class="data-table" aria-label="Professeurs">
        <thead>
            <tr>
                <th scope="col">Professeur</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Actions</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$profs): ?>
                <tr>
                    <td colspan="4">Aucun professeur enregistré.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($profs as $prof): ?>
                    <tr>
                        <td><?= htmlspecialchars($prof['nom']) ?>
                    <?= htmlspecialchars($prof['prenom']) ?>
                </td>
                        <td><?= htmlspecialchars($prof['email']) ?></td>
                        <td>
                            <a href="modifier_prof.php?id=<?= $prof['id_pr'] ?>">Modifier</a>
                            </td>
                 <td class="cell-actions">
                            <div class="table-actions">
                                <form method="post" action="listes_des_prof.php">
                                    <input type="hidden" name="id_pr" value="<?= (int)$prof['id_pr'] ?>">
                                    <button class="button button--danger button--small" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>







