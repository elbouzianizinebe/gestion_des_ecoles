<?php
$appPath = $appPath ?? '../';
$navigation = [
    'home' => ['Accueil', 'index.php'],
    'students' => ['Étudiants', 'students/listes_des_etudiants.php'],
    'classes' => ['Classes', 'classes/listes_classes.php'],
    'profs' => ['profs', 'profs/listes_des_prof.php'],
    'modules' => ['Modules', 'modules/liste_modules.php'],
    'trash' => ['Corbeille', 'students/corbeille.php'],
    'trash_classes' => ['Corbeille des classes', 'classes/corbeille_classes.php'],
 

];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1c3027">
    <title><?= htmlspecialchars($pageTitle) ?> · Gestion scolaire</title>
    <link rel="stylesheet" href="<?= $appPath ?>style.css">
</head>

<body class="app">
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    <aside class="sidebar">
        <a class="brand" href="<?= $appPath ?>index.php">
            <span class="brand-mark" aria-hidden="true"></span>
            <span>Gestion scolaire</span>
        </a>
        <nav class="primary-nav" aria-label="Navigation principale">
            <?php foreach ($navigation as $key => [$label, $path]): ?>
                <a href="<?= $appPath . $path ?>" <?= $section === $key ? 'aria-current="true"' : '' ?>>
                    <span class="nav-icon nav-icon--<?= $key === 'trash_classes' ? 'trash' : $key ?>" aria-hidden="true"></span>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <a class="sign-out" href="<?= $appPath ?>connection/logout.php">
            <span>Déconnexion</span><span aria-hidden="true">↗</span>
        </a>
    </aside>
    <div class="workspace">
        <header class="topbar">
            <nav class="breadcrumb" aria-label="Fil d'Ariane">
                <?php if ($section !== 'home'): ?>
                    <a href="<?= $appPath ?>index.php">Accueil</a><span aria-hidden="true">/</span>
                <?php endif; ?>
                <?php if (!empty($parentLink)): ?>
                    <a href="<?= $appPath . $navigation[$section][1] ?>"><?= $navigation[$section][0] ?></a><span aria-hidden="true">/</span>
                <?php endif; ?>
                <span aria-current="page"><?= htmlspecialchars($pageTitle) ?></span>
            </nav>
            <span class="account"><span class="account-mark" aria-hidden="true">AD</span> Administration</span>
        </header>
        <main class="page" id="contenu" tabindex="-1">