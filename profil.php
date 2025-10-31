<?php
session_start();
require_once 'db.php';

if(!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

if(isset($_POST['MODIF'])) {
    $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE login = ? AND id != ?");
    $check->execute([$_POST['pseudo'], $_SESSION['id']]);
    
    if($check->fetch()) {
        echo "Ce pseudo est déjà utilisé !";

    } else {
    $pdo->prepare("UPDATE utilisateurs SET login = ?, prenom = ?, nom = ? WHERE id = ?")
        ->execute([$_POST['pseudo'], $_POST['prenom'], $_POST['nom'], $_SESSION['id']]);

    $_SESSION['login'] = $_POST['pseudo'];
    $_SESSION['prenom'] = $_POST['prenom'];
    $_SESSION['nom'] = $_POST['nom'];
}
}

if(isset($_GET['action'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
</head>
<body>
    <h2>Bienvenue <?= $_SESSION['prenom'] ?></h2>
    <p>ID : <?= $_SESSION['id'] ?></p>

    <form method="POST">
        <label>Pseudo :</label><br />
        <input type="text" name="pseudo" value="<?= $_SESSION['login'] ?>"/><br />

        <label>Prénom :</label><br />
        <input type="text" name="prenom" value="<?= $_SESSION['prenom'] ?>"/><br />

        <label>Nom :</label><br />
        <input type="text" name="nom" value="<?= $_SESSION['nom'] ?>"/><br />
        
        <input type="submit" value="Modifier mon profil" name="MODIF"/><br />
    </form>

    <a href="profil.php?action=logout">Déconnexion</a>
</body>
</html>