<?php 
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id > 0) {
        $stmt = $connexion->prepare('UPDATE etudiants SET deleted = 0 WHERE id = ?');
        $stmt->execute([$id]);
    }
    header('Location: corbeille.php');
    exit;
}

$etudiants = $connexion->query(
    'SELECT id, nom, prenom, email FROM etudiants WHERE deleted = 1'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille</title>
</head>
<body>
<h1>Corbeille</h1>
<a href="listes_des_etudiants.php">Liste des étudiants</a>
<table border="1">
<thead>

    <tr><th>id</th>
    <th>nom</th>
    <th>prenom</th>
    <th>email</th>
    <th>action</th></tr>
</thead>

<?php foreach ($etudiants as $etudiant): ?>
                <tr>
                    <td><?= (int)$etudiant['id'] ?></td>
                    <td><?= htmlspecialchars($etudiant['nom']) ?></td>
                    <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
                    <td><?= htmlspecialchars($etudiant['email']) ?></td> 
                    <td>
                        <form method="post" action="corbeille.php" >
                            <input type="hidden" name="id" value="<?= (int)$etudiant['id'] ?>">
                            <button type="submit">Restaurer</button>
                        </form>

                    </td>
                </tr>
    
            <?php endforeach; ?>
        
    </table>
    
</body>
</html>