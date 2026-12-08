<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_cls', FILTER_VALIDATE_INT);
    if ($id > 0) {
        $stmt = $connexion->prepare('DELETE FROM classes WHERE id_cls = ?');
        $stmt->execute([$id]);
    }
    header('Location: listes_classes.php');
    exit;
}

$classes = $connexion->query(
    'SELECT c.id_cls, c.nom, COUNT(e.id) AS nombre_etudiants
     FROM classes c
     LEFT JOIN etudiants e ON e.class_id = c.id_cls AND e.deleted = 0
     GROUP BY c.id_cls, c.nom
     ORDER BY c.nom'
)->fetchAll();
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
    <a href="../index.php">Accueil</a>
    <a href="classes.php">Ajouter une classe</a>
   </header>
   <table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>nom</th>
            <th>Étudiants</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($classes as $classe) : ?>
            <tr>
                <td><?= (int)$classe['id_cls'] ?></td>
                <td><?= htmlspecialchars($classe['nom']) ?></td>
                <td><?= (int)$classe['nombre_etudiants'] ?></td>
                <td>
                    <a href="modifier_classes.php?id=<?= (int)$classe['id_cls'] ?>">Modifier</a>
                    <form method="post" action="listes_classes.php">
                        <input type="hidden" name="id_cls" value="<?= (int)$classe['id_cls'] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

   </table> 
</body>
</html>
