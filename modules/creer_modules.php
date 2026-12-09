<?php
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';

$erreur = '';
$id_md = $nom = $email = '';
$classeId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_md = filter_input(INPUT_POST, 'id_md',FILTER_VALIDATE_INT );
    $id_cls = filter_input(INPUT_POST, 'id_cls', FILTER_VALIDATE_INT);
    $nom = trim($_POST['nom'] ??'');
     
    if ($nom =='' || $id_cls ==''){
    $erreur = "Toutes les champs sont obligatoires.";
    }
    else{
        try {
            $stmt = $connexion->prepare("INSERT INTO modules (nom, id_cls) VALUES (?, ?)");
              $stmt->execute([$nom, $id_cls]);
            header('Location: listes_des_Modules.php');
            exit;

        } catch (PDOException $e) {
    error_log($e->getMessage());

    if ($e->getCode() == '23000') {

        $erreur = "Impossible d'ajouter: classe inexistante ou module déjà existant.";
    } else {
        $erreur = "Erreur lors de l'ajout du module.";
    }
}
    
}
}
$classes = $connexion->query('SELECT id_cls, nom FROM classes ORDER BY nom')->fetchAll();
$section = 'modules';
$pageTitle = 'Nouveau module';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';

?>
<header class="page-header"><h1>Nouveau module</h1></header>
<div class="panel form-panel">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form action="creer_modules.php" method="post">
        <div class="form-fields form-fields--columns">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
            </div>
             <div class="field">
                <label for="class_id">Classe</label>
                <select id="class_id" name="class_id">
                    <option value="">Aucune classe</option>
                    <?php foreach ($classes as $classe): ?>
                        <option value="<?= (int)$classe['id_cls'] ?>" <?= (int)$classe['id_cls'] === $classeId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($classe['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                </div>
                 <div class="form-actions">
            <button class="button" type="submit" name="inscrire">ajoute module</button>
            <a class="button button--quiet" href="listes_des_etudiants.php">Annuler</a>
        </div>
        </form>