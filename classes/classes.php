<?php    
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$erreur = '';
$message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    if ($nom === '') {
        $erreur = "Le nom de la classe est obligatoire.";
    } else {
        try {
            $stmt = $connexion->prepare("INSERT INTO classes (nom) VALUES (?)");
            $stmt->execute([$nom]);
            $message = "Classe ajoutée.";
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Cette classe existe déjà." : "Impossible d'ajouter la classe.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>les_classes</title>
</head>
<body>
    <header>
        <h1>Les Classes:</h1>

        <a href="../index.php">Accueil</a>
        <a href="listes_classes.php">La liste des classes</a>
    </header>
   <h2>Ajouter une classe :</h2>
    <?php if ($erreur): ?>
    <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
 <?php if ($message): ?>
    <p style="color:green"><?= htmlspecialchars($message) ?></p>
<?php endif; ?> 
   <form method="post" action="">
<label for="nom">Nom de classe :</label>
<input type="text" id="nom" name="nom" maxlength="100" required><br>
<input type="submit" name="Ajouter" value="ajouter">

   </form>
</body>
</html>