<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

$erreur = null;
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cls = isset($_POST['id_cls']) ? (int)$_POST['id_cls'] : null;
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : null;

    if ($id_cls && $nom) {
        $stmt = $connexion->prepare("UPDATE classes SET nom = ? WHERE id_cls = ?");
        $result = $stmt->execute([$nom, $id_cls]);

        if ($result) {
            $message = "Classe modifiée avec succès.";
        } else {
            $erreur = "Erreur lors de la modification de la classe.";
        }
    } else {
        $erreur = "Tous les champs sont requis.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form method="post" action="listes_classes.php">
    
     <input type="hidden" name="id_cls" value="<?= isset($_POST['id_cls']) ? (int)$_POST['id_cls'] : '' ?>">

   </form> 
</body>
</html>