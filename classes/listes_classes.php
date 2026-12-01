<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$erreur =''; 
$message = '';

if($_SERVER['REQUEST_METHOD']=="POST"){
$stmt=$connexion->prepare("SELECT * FROM classes ");
$stmt->execute();
$classes = $stmt->fetchall();

}


?>




<!DOCTYPE html>
<html lang="en">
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
    <theader>
        <tr>
            <th>ID</th>
            <th>nom</th>
        </tr>
    </theader>

   </table> 
</body>
</html>