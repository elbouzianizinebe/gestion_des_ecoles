<?PHP 
require __DIR__ . '/connection/connexion.php';
$loginPath = 'connection/login.php';
require __DIR__ . '/connection/auth.php';
// session_start();
if (empty($_SESSION['id'])) {
   header('Location: ' . $loginPath);
   exit;
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>student manager</title>
    
</head>
<body>
   <header>
    <h1>Student Manager</h1>
    <p class="desc"> Welcome to the home page</p>
    <nav>
        <a href="index.php">Accueil</a><br>
        <a href="students/formulaire.php">Formulaire d'inscription</a><br>
        <a href="students/listes_des_etudiants.php">Liste des étudiants</a><br>
        <a href="classes/classes.php">Formulaire des classes</a><br>
        <a href="classes/listes_classes.php">Liste des classes</a><br>
        <a href="connection/logout.php">logout</a>
    </nav>
  </header>
 
<main>

</main>
    <footer>© 2026 Student Manager</footer>

</body>
</html>