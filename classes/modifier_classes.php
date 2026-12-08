<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $connexion->prepare('SELECT nom FROM classes WHERE id_cls = ?');
$stmt->execute([$id]);
$classe = $stmt->fetch();

if (!$classe) {
    header('Location: listes_classes.php');
    exit;
}

$nom = $classe['nom'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    if ($nom === '') {
        $erreur = "Le nom de la classe est obligatoire.";
    } else {
        try {
            $stmt = $connexion->prepare('UPDATE classes SET nom = ? WHERE id_cls = ?');
            $stmt->execute([$nom, $id]);
            header('Location: listes_classes.php');
            exit;
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Cette classe existe déjà." : "Impossible de modifier la classe.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la classe</title>
</head>
<body>
    <h1>Modifier la classe</h1>
    <a href="listes_classes.php">La liste des classes</a>
    <?php if ($erreur): ?>
        <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form method="post">
        <label for="nom">Nom de la classe :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" required>
        <button type="submit">Modifier la classe</button>
    </form>
</body>
</html>