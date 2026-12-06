<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

$erreur = null;
$message = null;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cls = isset($_POST['id_cls']) ? (int)$_POST['id_cls'] : null;
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : null;

    if ($id_cls && $nom!=='') {
        $stmt = $connexion->prepare("UPDATE classes SET nom = ? WHERE id_cls = ?");
        $resultat = $stmt->execute([$nom, $id_cls]);

        if ($resultat) {
            $message = "Classe modifiée avec succès.";
        } else {
            $erreur = "Erreur lors de la modification de la classe.";
        }
    } else {
        $erreur = "Tous les champs sont requis.";
    }
}
$stmt = $connexion->prepare("SELECT * FROM classes");
$stmt->execute();
$classes = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <?php if ($message): ?>
        <p style="color:green"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <?php foreach ($classes as $classe): ?>
   <form method="post" action="listes_classes.php">
    <label>Ancien Nom:</label><br>
    <input type="text" name="nom" value="<?= htmlspecialchars($classe['nom']) ?>" required>
    <input type="hidden" name="id_cls" value="<?= (int)$classe['id_cls'] ?>"><br>
    <label>nouveau Nom:</label><br>
    <input type="text" name="nom" required><br>
    <button type="submit">Modifier la classe</button>
       </form>
    <?php endforeach; ?>
 
</body>
</html>