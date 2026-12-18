<?php
require __DIR__ . '/connection/connexion.php';
$loginPath = 'connection/login.php';
require __DIR__ . '/connection/auth.php';

foreach (['etudiants', 'classes', 'profs', 'modules'] as $table) {
    try {
        $connexion->exec("ALTER TABLE $table ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL");
    } catch (PDOException $e) {
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $type = $_POST['type'] ?? '';
    $action = $_POST['action'] ?? '';

    if ($id > 0) {
        if ($type === 'etudiant') {
            if ($action === 'supprimer') {
                $stmt = $connexion->prepare('DELETE FROM etudiants WHERE id = ? AND deleted = 1');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Étudiant supprimé définitivement.";
            } else {
                $stmt = $connexion->prepare('UPDATE etudiants SET deleted = 0, deleted_at = NULL WHERE id = ?');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Étudiant restauré avec succès.";
            }
        } elseif ($type === 'classe') {
            if ($action === 'supprimer') {
                $stmt = $connexion->prepare('DELETE FROM classes WHERE id_cls = ? AND class_deleted = 1');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Classe supprimée définitivement.";
            } else {
                $stmt = $connexion->prepare('UPDATE classes SET class_deleted = 0, deleted_at = NULL WHERE id_cls = ?');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Classe restaurée avec succès.";
            }
        } elseif ($type === 'prof') {
            if ($action === 'supprimer') {
                $stmt = $connexion->prepare('DELETE FROM profs WHERE id_pr = ? AND pf_deleted = 1');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Professeur supprimé définitivement.";
            } else {
                $stmt = $connexion->prepare('UPDATE profs SET pf_deleted = 0, deleted_at = NULL WHERE id_pr = ?');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Professeur restauré avec succès.";
            }
        } elseif ($type === 'module') {
            if ($action === 'supprimer') {
                $stmt = $connexion->prepare('DELETE FROM modules WHERE id_md = ? AND md_deleted = 1');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Module supprimé définitivement.";
            } else {
                $stmt = $connexion->prepare('UPDATE modules SET md_deleted = 0, deleted_at = NULL WHERE id_md = ?');
                $stmt->execute([$id]);
                $_SESSION['flash'] = "Module restauré avec succès.";
            }
        }
    }

    header('Location: corbeille.php');
    exit;
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$search = trim($_GET['q'] ?? '');
$typeFilter = trim($_GET['type'] ?? '');

$baseSql = "
    SELECT * FROM (
        SELECT id AS item_id, 'etudiant' AS item_type, CONCAT(prenom, ' ', nom) AS item_name, email AS item_info, deleted_at
        FROM etudiants WHERE deleted = 1
        UNION ALL
        SELECT id_cls AS item_id, 'classe' AS item_type, nom AS item_name, '' AS item_info, deleted_at
        FROM classes WHERE class_deleted = 1
        UNION ALL
        SELECT id_pr AS item_id, 'prof' AS item_type, CONCAT(prenom, ' ', nom) AS item_name, email AS item_info, deleted_at
        FROM profs WHERE pf_deleted = 1
        UNION ALL
        SELECT id_md AS item_id, 'module' AS item_type, nom AS item_name, '' AS item_info, deleted_at
        FROM modules WHERE md_deleted = 1
    ) AS corbeille_items
    WHERE 1 = 1
";

$params = [];
if ($search !== '') {
    $baseSql .= " AND (item_name LIKE ? OR item_info LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}
if (in_array($typeFilter, ['etudiant', 'classe', 'prof', 'module'], true)) {
    $baseSql .= " AND item_type = ?";
    $params[] = $typeFilter;
}

$baseSql .= " ORDER BY deleted_at IS NULL, deleted_at DESC, item_id DESC";

$stmt = $connexion->prepare($baseSql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$typeLabels = [
    'etudiant' => 'Étudiant',
    'classe'   => 'Classe',
    'prof'     => 'Professeur',
    'module'   => 'Module',
];

$appPath = '';
$section = 'trash';
$pageTitle = 'Corbeille';
require __DIR__ . '/includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1>Corbeille</h1>
        <p><?= count($items) ?> <?= count($items) === 1 ? 'élément supprimé' : 'éléments supprimés' ?></p>
    </div>
</header>

<?php if ($flash !== ''): ?>
    <p class="notice notice--success" role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<form class="panel filter-bar" method="get" action="corbeille.php" role="search">
    <div class="filter-field">
        <label for="search-corbeille">Rechercher</label>
        <input type="search" id="search-corbeille" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Nom ou e-mail…">
    </div>
    <div class="filter-field filter-field--select">
        <label for="filter-type">Type</label>
        <select id="filter-type" name="type">
            <option value="">Tous les types</option>
            <option value="etudiant" <?= $typeFilter === 'etudiant' ? 'selected' : '' ?>>Étudiants</option>
            <option value="classe" <?= $typeFilter === 'classe' ? 'selected' : '' ?>>Classes</option>
            <option value="prof" <?= $typeFilter === 'prof' ? 'selected' : '' ?>>Professeurs</option>
            <option value="module" <?= $typeFilter === 'module' ? 'selected' : '' ?>>Modules</option>
        </select>
    </div>
    <div class="filter-actions">
        <button class="button" type="submit">Filtrer</button>
        <?php if ($search !== '' || $typeFilter !== ''): ?>
            <a class="button button--quiet" href="corbeille.php">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<div class="panel table-panel">
    <table class="data-table" aria-label="Éléments dans la corbeille">
        <thead>
            <tr>
                <th scope="col">Type</th>
                <th scope="col">Nom</th>
                <th scope="col">Date de suppression</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$items): ?>
                <tr><td class="empty-cell" colspan="4"><?= ($search !== '' || $typeFilter !== '') ? 'Aucun élément ne correspond à votre recherche.' : 'La corbeille est vide.' ?></td></tr>
            <?php endif; ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><span class="class-label"><?= htmlspecialchars($typeLabels[$item['item_type']] ?? $item['item_type']) ?></span></td>
                    <td>
                        <span class="identity-name"><?= htmlspecialchars($item['item_name']) ?></span>
                        <?php if ($item['item_info'] !== ''): ?>
                            <span class="identity-id"><?= htmlspecialchars($item['item_info']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="cell-email">
                        <?= $item['deleted_at'] ? htmlspecialchars(date('d/m/Y H:i', strtotime($item['deleted_at']))) : '—' ?>
                    </td>
                    <td class="cell-actions">
                        <div class="table-actions">
                            <form method="post" action="corbeille.php" class="table-actions">
                                <input type="hidden" name="id" value="<?= (int)$item['item_id'] ?>">
                                <input type="hidden" name="type" value="<?= htmlspecialchars($item['item_type']) ?>">
                                <button class="button button--quiet button--small" type="submit" name="action" value="restaurer">Restaurer</button>
                                <button class="button button--danger button--small" type="submit" name="action" value="supprimer" onclick="return confirm('Supprimer définitivement cet élément ?');">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
