<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT * FROM etudiants WHERE id = ? AND deleted = 0');
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    http_response_code(404);
    exit("Étudiant introuvable.");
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
    } elseif ($classeId !== null && $classeId < 1) {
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

$classes = $connexion->query('SELECT id_cls, nom FROM classes ORDER BY nom')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier étudiant</title>
</head>

<body>

    <h1>Modifier les données de l'étudiant</h1>

    <a href="../index.php">Accueil</a>

    <?php if ($erreur): ?>
        <p style="color:red;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <h2>Modification</h2>

    <form method="POST">

        <label>Nom :</label>
        <input type="text" name="nom"
            value="<?= htmlspecialchars($nom) ?>" required>
        <br>

        <label>Prénom :</label>
        <input type="text" name="prenom"
            value="<?= htmlspecialchars($prenom) ?>" required>
        <br>

        <label>Email :</label>
        <input type="email" name="email"
            value="<?= htmlspecialchars($email) ?>" required>
        <br>

        <label for="class_id">Classe :</label>
        <select id="class_id" name="class_id">
            <option value="">Aucune classe</option>
            <?php foreach ($classes as $classe): ?>
                <option value="<?= (int)$classe['id_cls'] ?>" <?= (int)$classe['id_cls'] === (int)$classeId ? 'selected' : '' ?>>
                    <?= htmlspecialchars($classe['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br>

        <label>Nouveau mot de passe (facultatif) :</label>
        <input type="password" name="new_mdp" minlength="6">
        <br>

        <label>Confirmer le nouveau mot de passe :</label>
        <input type="password" name="confirmation" minlength="6">
        <br>

        <button type="submit">Modifier</button>

    </form>

</body>
</html>
