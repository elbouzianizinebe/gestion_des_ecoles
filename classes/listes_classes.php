<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$erreur =''; 
$message = '';


$stmt=$connexion->prepare("SELECT * FROM classes ");
$stmt->execute();
$classes = $stmt->fetchall();




?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <header>
    <h1>La Liste Des Classe: </h1>
    <p> Bienvenue à votre liste de classe ! 🎓</p>
    <a href="classes.php">formulaire d'ajout de classe</a>
    <a href="listes_classes.php">La Liste des classes</a>
   </header>
   <table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>nom</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($classes as $classe) : ?>
            <tr>
                <td><?= (int)$classe['id_cls'] ?></td>
                <td><?= htmlspecialchars($classe['nom']) ?></td>
                <td>
                    <form method="post" action="modifier_classes.php">
                        <input type="hidden" name="id_cls" value="<?= (int)$classe['id_cls'] ?>">
                        <input type="submit" value="Modifier la classe">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

   </table> 
</body>
</html>