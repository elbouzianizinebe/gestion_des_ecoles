<?php    
require __DIR__ . '/../connection/connexion.php';
require_once __DIR__ . '/../connection/auth.php';
$erreur = '';
$message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $id_pr = ($_POST['id_pr'] ?? '') === '' ? null : filter_input(INPUT_POST, 'id_pr', FILTER_VALIDATE_INT);
    if ($nom === '') {
        $erreur = "Le nom de la classe est obligatoire.";
    } else {
        try {
            $stmt = $connexion->prepare("INSERT  INTO classes (nom, id_pr) VALUES (?, ?)");
            $stmt->execute([$nom, $id_pr]);
            $message = "Classe ajoutée.";
        } catch (PDOException $e) {
            $erreur = $e->errorInfo[1] === 1062 ? "Cette classe existe déjà." : "Impossible d'ajouter la classe.";
        }
    }
}

$profs = $connexion->query('SELECT id_pr, nom, prenom FROM profs WHERE pf_deleted = 0 ORDER BY nom')->fetchAll();

$section = 'classes';
$pageTitle = 'Ajouter une classe';
$parentLink = true;
require __DIR__ . '/../includes/layout.php';
?>
<header class="page-header"><h1>Ajouter une classe</h1></header>

<div class="panel form-panel form-panel--short">
    <?php if ($erreur): ?>
        <p class="notice notice--error" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <?php if ($message): ?>
        <p class="notice notice--success" role="status"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <div class="field">
            <label for="nom">Nom de la classe</label>
            <input type="text" id="nom" name="nom" maxlength="100" required>
        </div><BR>
        <div class="field">
            <label for="id_pr">Professeur</label>
            <select id="id_pr" name="id_pr">
                <option value="">Aucun professeur</option>
                <?php foreach ($profs as $prof): ?>
                    <option value="<?= (int)$prof['id_pr'] ?>">
                        <?= htmlspecialchars($prof['nom'] . ' ' . $prof['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-actions">
            <button class="button" type="submit">Ajouter la classe</button>
            <a class="button button--quiet" href="listes_classes.php">Voir les classes</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_end.php'; ?>
