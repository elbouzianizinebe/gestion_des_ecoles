<?php

require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$etudiants = $connexion->query(
    "SELECT e.id, e.nom, e.prenom, e.email, c.nom AS classe_nom
     FROM etudiants e
     LEFT JOIN classes c ON e.class_id = c.id_cls
     WHERE e.deleted = 0"
)->fetchAll();


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants</title>
</head>

<body>
    <header>
        <h1>Liste des Étudiants</h1>
        <p>Bienvenue à la liste des étudiants !</p>
        <a href="../index.php">Accueil</a><br>
        <a href="formulaire.php">Formulaire</a><br>
        <a href="listes_des_etudiants.php">Liste des étudiants</a><br>
    </header>

    <table border="1">
        <caption>Liste de Modification:</caption>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Action</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($etudiants as $etudiant): ?>
                <tr>
                    <td><?= (int)$etudiant['id'] ?></td>
                    <td><?= htmlspecialchars($etudiant['nom']) ?></td>
                    <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
                    <td><?= htmlspecialchars($etudiant['email']) ?></td>
                    <td><?= htmlspecialchars($etudiant['classe_nom'] ?? '—') ?></td>
                    <td>
                        <a href="modifier.php?id=<?= (int)$etudiant['id_cls'] ?>">Modifier</a>
                    </td>
                    <td>
                        <form method="post" action="Supprimer.php">
                            <input type="hidden" name="id" value="<?= (int)$etudiant['id'] ?>">
                            <input type="hidden" name="deleted" value="1">
                            <button type="submit">supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form method="post" action="corbeille.php">
        <input type="hidden" name="deleted" value="1">
        <button type="submit">corbeille</button>
    </form>
</body>

</html>