<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';
$erreur = '';
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$module_id = ($_POST['module_id'] ?? '') === '' ? null : filter_input(INPUT_POST, 'module_id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nom === '' || $prenom === '' || $email === '' || !$module_id || $module_id < 1) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse e-mail invalide.";
    } else {
        try {
            $connexion->beginTransaction();
            $stmt = $connexion->prepare("INSERT INTO profs (nom, prenom, email) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email]);
            $prof_id = $connexion->lastInsertId();
            $stmt = $connexion->prepare("UPDATE modules SET id_pr = ? WHERE id_md = ?");
            $stmt->execute([$prof_id, $module_id]);
            $connexion->commit();
            $_SESSION['flash'] = "Professeur ajouté avec succès.";
            header('Location: listes_des_prof.php');
            exit;
        } catch (PDOException $e) {
            if ($connexion->inTransaction()) {
                $connexion->rollBack();
            }
            $erreur = $e->errorInfo[1] === 1062 ? "Ce professeur existe déjà." : "Impossible d'ajouter le professeur.";
        }
    }
}
$modules = $connexion->query('SELECT id_md, nom FROM modules WHERE md_deleted = 0 ORDER BY nom')->fetchAll();
$section = 'profs';
$pageTitle = 'Nouvelle inscription';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Nouvelle inscription</h1></header>
<div class="panel form-panel">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form action="ajout_prof.php" method="post">
        <div class="form-fields form-fields--columns">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
            </div><br>
            <div class="field">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
            </div><br>
            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div><br>
           <div class="field">
    <label for="module_id">Module</label>
    <select id="module_id" name="module_id" required>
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
          <button class="button" type="submit" name="inscrire">Inscrire le prof</button>
            <a class="button button--quiet" href="listes_des_prof.php">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>