<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT * FROM etudiants WHERE id = ? AND deleted = 0');
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    http_response_code(404);
    $section = 'students';
    $pageTitle = 'Étudiant introuvable';
    $parentLink = true;
    require __DIR__ . '/../includes/layout.php';
    ?>
    <header class="page-header"><h1>Étudiant introuvable</h1></header>
    <a class="button button--quiet" href="listes_des_etudiants.php">Retour à la liste des étudiants</a>
    <?php
    require __DIR__ . '/../includes/layout_end.php';
    exit;
}

$erreur = '';
$nom = $etudiant['nom'];
$prenom = $etudiant['prenom'];
$email = $etudiant['email'];
$classeId = $etudiant['class_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nouveau_mdp = $_POST['new_mdp'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $classeId = ($_POST['class_id'] ?? '') === '' ? null : filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);

    if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Le nom, le prénom et un e-mail valide sont obligatoires.";
    } elseif ($classeId === false || ($classeId !== null && $classeId < 1)) {
        $erreur = "Classe invalide.";
    } elseif ($nouveau_mdp !== $confirmation) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif ($nouveau_mdp !== '' && strlen($nouveau_mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $password = $nouveau_mdp === '' ? $etudiant['mot_de_passe'] : password_hash($nouveau_mdp, PASSWORD_DEFAULT);
        try {
            $stmt = $connexion->prepare(
                'UPDATE etudiants SET nom = ?, prenom = ?, email = ?, mot_de_passe = ?, class_id = ? WHERE id = ? AND deleted = 0'
            );
            $stmt->execute([$nom, $prenom, $email, $password, $classeId, $id]);
            $_SESSION['flash'] = "Étudiant modifié avec succès.";
            header('Location: listes_des_etudiants.php');
            exit;
        } catch (PDOException $e) {
            $erreur = match ($e->errorInfo[1]) {
                1062 => "Cet e-mail existe déjà.",
                1452 => "Cette classe n'existe plus.",
                default => "Erreur lors de la modification.",
            };
        }
    }
}

$classes = $connexion->query('SELECT id_cls, nom FROM classes WHERE class_deleted = 0 ORDER BY nom')->fetchAll();

$section = 'students';
$pageTitle = 'Modifier l’étudiant';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header">
    <div>
        <h1>Modifier l’étudiant</h1>
        <p><?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></p>
    </div>
</header>

<div class="panel form-panel">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form method="post">
        <div class="form-fields form-fields--columns">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
            </div>
            <div class="field">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
            </div>
            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="field">
                <label for="class_id">Classe</label>
                <select id="class_id" name="class_id">
                    <option value="">Aucune classe</option>
                    <?php foreach ($classes as $classe): ?>
                        <option value="<?= (int)$classe['id_cls'] ?>" <?= (int)$classe['id_cls'] === (int)$classeId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($classe['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="new_mdp">Nouveau mot de passe</label>
                <input type="password" id="new_mdp" name="new_mdp" minlength="6" autocomplete="new-password"
                       aria-describedby="password-hint">
            </div>
            <div class="field">
                <label for="confirmation">Confirmer le mot de passe</label>
                <input type="password" id="confirmation" name="confirmation" minlength="6" autocomplete="new-password">
            </div>
            <p class="field-hint field--full" id="password-hint">Laissez ces deux champs vides pour conserver le mot de passe actuel.</p>
        </div>
        <div class="form-actions">
            <button class="button" type="submit">Enregistrer</button>
            <a class="button button--quiet" href="listes_des_etudiants.php">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
