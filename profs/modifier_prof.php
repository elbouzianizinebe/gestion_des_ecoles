<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$id_pr = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT * FROM profs WHERE id_pr = ? AND pf_deleted = 0');
$stmt->execute([$id_pr]);
$profs = $stmt->fetch();

if (!$profs) {
    header('Location: listes_des_prof.php');
    exit;
}
$nom = $profs['nom'];
$prenom = $profs['prenom'];
$email = $profs['email'];
$stmt = $connexion->prepare('SELECT id_md FROM modules WHERE id_pr = ? AND md_deleted = 0 LIMIT 1');
$stmt->execute([$id_pr]);
$currentModule = $stmt->fetchColumn();
$module_id = $currentModule === false ? null : (int)$currentModule;
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $module_id = ($_POST['module_id'] ?? '') === '' ? null : filter_input(INPUT_POST, 'module_id', FILTER_VALIDATE_INT);

    if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Le nom, le prénom et un e-mail valide sont obligatoires.";
    } elseif ($module_id === false || ($module_id !== null && $module_id < 1)) {
        $erreur = "Module invalide.";
    } else {
        try {
            $connexion->beginTransaction();
            $stmt = $connexion->prepare('UPDATE profs SET nom = ?, prenom = ?, email = ? WHERE id_pr = ?');
            $stmt->execute([$nom, $prenom, $email, $id_pr]);
            $stmt = $connexion->prepare('UPDATE modules SET id_pr = NULL WHERE id_pr = ?');
            $stmt->execute([$id_pr]);
            if ($module_id !== null) {
                $stmt = $connexion->prepare('UPDATE modules SET id_pr = ? WHERE id_md = ?');
                $stmt->execute([$id_pr, $module_id]);
            }
            $connexion->commit();
            $_SESSION['flash'] = "Professeur modifié avec succès.";
            header('Location: listes_des_prof.php');
            exit;
        } catch (PDOException $e) {
            if ($connexion->inTransaction()) {
                $connexion->rollBack();
            }
            $erreur = $e->errorInfo[1] === 1062 ? "Ce professeur existe déjà." : "Impossible de modifier le professeur.";
        }
    }
}

$modules = $connexion->query('SELECT id_md, nom FROM modules WHERE md_deleted = 0 ORDER BY nom')->fetchAll();

$section = 'profs';
$pageTitle = 'Modifier le professeur';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Modifier le professeur</h1></header>
<div class="panel form-panel">
<?php if ($erreur): ?>
    <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<form method="post">
    <div class="form-fields form-fields--columns">
        <div class="field">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" required>
        </div>
        <div class="field">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" maxlength="100" required>
        </div>
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" maxlength="254" required>
        </div>
        <div class="field">
            <label for="module_id">Module</label>
            <select id="module_id" name="module_id">
                <option value="">Aucun</option>
                <?php foreach ($modules as $module): ?>
                    <option value="<?= (int)$module['id_md'] ?>" <?= (int)$module['id_md'] === (int)$module_id ? 'selected' : '' ?>>
                        <?= htmlspecialchars($module['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-actions">
        <button class="button" type="submit">Modifier</button>
        <a class="button button--quiet" href="listes_des_prof.php">Annuler</a>
    </div>
</form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>



