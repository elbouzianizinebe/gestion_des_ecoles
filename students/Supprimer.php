<?php
require __DIR__ . '/../connection/connexion.php';
require __DIR__ . '/../connection/auth.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $stmt = $connexion->prepare('UPDATE etudiants SET deleted = 1 WHERE id = ?');
    $stmt->execute([$id]);
    $_SESSION['flash'] = "Étudiant supprimé avec succès.";
}

header('Location: listes_des_etudiants.php');
exit;
