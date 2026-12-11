<?PHP 
require __DIR__ . '/connection/connexion.php';
$loginPath = 'connection/login.php';
require __DIR__ . '/connection/auth.php';
// session_start();
if (empty($_SESSION['id'])) {
   header('Location: ' . $loginPath);
   exit;
}

$appPath = '';
$section = 'home';
$pageTitle = 'Tableau de bord';
require __DIR__ . '/includes/layout.php';
?>
<header class="page-header">
    <h1>Tableau de bord</h1>
</header>

<section class="home-grid" aria-label="Gestion scolaire">
    <article class="home-card">
        <span class="feature-mark" aria-hidden="true"><span class="nav-icon nav-icon--students"></span></span>
        <h2>Étudiants</h2>
        <a class="feature-link" href="students/listes_des_etudiants.php">Liste des étudiants <span aria-hidden="true">→</span></a>
        <a class="feature-link" href="students/formulaire.php">Nouvelle inscription <span aria-hidden="true">→</span></a>
    </article>
    <article class="home-card home-card--classes">
        <span class="feature-mark" aria-hidden="true"><span class="nav-icon nav-icon--classes"></span></span>
        <h2>Classes</h2>
        <a class="feature-link" href="classes/listes_classes.php">Liste des classes <span aria-hidden="true">→</span></a>
        <a class="feature-link" href="classes/classes.php">Ajouter une classe <span aria-hidden="true">→</span></a>
    </article>
   
     <article class="home-card home-card--modules">
        <span class="feature-mark" aria-hidden="true"><span class="nav-icon nav-icon--modules"></span></span>
        <h2>Modules</h2>
        <a class="feature-link" href="modules/liste_modules.php"> Liste des modules<span  aria-hidden="true">→</span></a>
        <a class="feature-link" href="modules/creer_modules.php">ajouter un module<span  aria-hidden="true">→</span></a>
    </article>
     <article class="home-card home-card--modules">
        <span class="feature-mark" aria-hidden="true"><span class="nav-icon nav-icon--modules"></span></span>
        <h2>Professeurs</h2>
        <a class="feature-link" href="profs/listes_des_profs.php"> Liste des professeurs<span  aria-hidden="true">→</span></a>
        <a class="feature-link" href="profs/ajout_prof.php">ajouter un professeur<span  aria-hidden="true">→</span></a>
    </article>
</section>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
