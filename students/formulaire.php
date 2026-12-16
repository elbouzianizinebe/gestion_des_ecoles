<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$erreur = '';
$nom = $prenom = $email = '';
$classeId = null;
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $nom = trim($_POST['nom'] ??'');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $classeId = ($_POST['class_id'] ?? '') === '' ? null : filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);
    
    if ($nom === '' || $prenom === '' || $email === '' || $mot_de_passe === '') {
        $erreur = "Tous les champs sont obligatoires.";}
    elseif (!filter_var($email , FILTER_VALIDATE_EMAIL)){
        $erreur = "email invalide.";
    }
    elseif(strlen($mot_de_passe)<6){
        $erreur ="le mot de passe doit contenir au moins 6 caractéres.";
    }
    elseif ($classeId !== null && $classeId < 1) {
        $erreur = "Classe invalide.";
    } else {
        try {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $connexion->prepare(
                "INSERT INTO etudiants (nom, prenom, email, mot_de_passe, class_id) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$nom, $prenom, $email, $hash, $classeId]);
            $_SESSION['flash'] = "Étudiant ajouté avec succès.";
            header('Location: listes_des_etudiants.php');
            exit;

        }
        catch (PDOException $e) {
            $erreur = match ($e->errorInfo[1]) {
                1062 => "Cet e-mail existe déjà.",
                1452 => "Cette classe n'existe plus.",
                default => "Erreur lors de l'ajout.",
            };
        }
    }
}


$classes = $connexion->query('SELECT id_cls, nom FROM classes WHERE class_deleted = 0 ORDER BY nom')->fetchAll();

$section = 'students';
$pageTitle = 'Nouvelle inscription';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Nouvelle inscription</h1></header>

<div class="panel form-panel">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form action="formulaire.php" method="post">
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
                        <option value="<?= (int)$classe['id_cls'] ?>" <?= (int)$classe['id_cls'] === $classeId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($classe['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="new-password"
                       minlength="6" aria-describedby="password-hint" required>
                <p class="field-hint" id="password-hint">Au moins 6 caractères.</p>
            </div>
        </div>
        <div class="form-actions">
            <button class="button" type="submit" name="inscrire">Inscrire l’étudiant</button>
            <a class="button button--quiet" href="listes_des_etudiants.php">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
