<?php
require_once __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: listes_classes.php');
    exit;
}

$search = trim($_GET['q'] ?? '');

$stmt = $connexion->prepare("SELECT id_cls, nom FROM classes WHERE id_cls = ? AND class_deleted = 0");
$stmt->execute([$id]);
$classe = $stmt->fetch();
if (!$classe) {
    http_response_code(404);
    exit("Cette classe n'est pas disponible.");
}

if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $connexion->prepare(
        "SELECT id, nom, prenom, email
         FROM etudiants
         WHERE class_id = ? AND deleted = 0 AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)
         ORDER BY nom, prenom"
    );
    $stmt->execute([$id, $like, $like, $like]);
} else {
    $stmt = $connexion->prepare(
        "SELECT id, nom, prenom, email
         FROM etudiants
         WHERE class_id = ? AND deleted = 0
         ORDER BY nom, prenom"
    );
    $stmt->execute([$id]);
}
$etudiants = $stmt->fetchAll();

$stmt = $connexion->prepare(
    "SELECT m.id_md, m.nom AS module, p.prenom AS prof_prenom, p.nom AS prof_nom
     FROM modules m
     LEFT JOIN profs p ON p.id_pr = m.id_pr AND p.pf_deleted = 0
     WHERE m.id_cls = ? AND m.md_deleted = 0
     ORDER BY m.nom"
);
$stmt->execute([$id]);
$modules = $stmt->fetchAll();

$section = 'classes';
$pageTitle = 'Profil · ' . $classe['nom'];
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1><?= htmlspecialchars($classe['nom']) ?></h1>
        <p><?= count($etudiants) ?> <?= count($etudiants) === 1 ? 'étudiant' : 'étudiants' ?> · <?= count($modules) ?> <?= count($modules) === 1 ? 'module' : 'modules' ?></p>
    </div>
    <div class="table-actions">
        <a class="button button--quiet" href="modifier_classes.php?id=<?= (int)$id ?>">Modifier</a>
        <a class="button button--quiet" href="listes_classes.php">Retour aux classes</a>
    </div>
</header>

<form class="panel filter-bar" method="get" action="profil_classe.php" role="search">
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <div class="filter-field">
        <label for="search-classe-etudiants">Rechercher un étudiant</label>
        <input type="search" id="search-classe-etudiants" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Nom, prénom ou e-mail…">
    </div>
    <div class="filter-actions">
        <button class="button" type="submit">Filtrer</button>
        <?php if ($search !== ''): ?>
            <a class="button button--quiet" href="profil_classe.php?id=<?= (int)$id ?>">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<h2 style="margin: 0 0 12px;">Étudiants</h2>
<div class="panel table-panel" style="margin-bottom: 28px;">
    <table class="data-table" aria-label="Étudiants de la classe">
        <thead>
            <tr>
                <th scope="col">Nom complet</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$etudiants): ?>
                <tr><td class="empty-cell" colspan="3"><?= $search !== '' ? 'Aucun étudiant ne correspond à votre recherche.' : 'Aucun étudiant dans cette classe.' ?></td></tr>
            <?php endif; ?>
            <?php foreach ($etudiants as $e): ?>
                <tr>
                    <td>
                        <span class="identity-name"><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></span>
                        <span class="identity-id">#<?= (int)$e['id'] ?></span>
                    </td>
                    <td class="cell-email"><?= htmlspecialchars($e['email']) ?></td>
                    <td class="cell-actions">
                        <div class="table-actions">
                            <a class="button button--quiet button--small" href="../students/modifier.php?id=<?= (int)$e['id'] ?>">Modifier</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<h2 style="margin: 0 0 12px;">Modules et professeurs</h2>
<div class="panel table-panel">
    <table class="data-table" aria-label="Modules et professeurs de la classe">
        <thead>
            <tr>
                <th scope="col">Module</th>
                <th scope="col">Professeur</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$modules): ?>
                <tr><td class="empty-cell" colspan="2">Aucun module assigné à cette classe.</td></tr>
            <?php endif; ?>
            <?php foreach ($modules as $m): ?>
                <?php $profNom = trim(($m['prof_prenom'] ?? '') . ' ' . ($m['prof_nom'] ?? '')); ?>
                <tr>
                    <td><?= htmlspecialchars($m['module']) ?></td>
                    <td><?= $profNom !== '' ? htmlspecialchars($profNom) : '<span class="no-class">Non assigné</span>' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
