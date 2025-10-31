<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>
    <h2>Inscription</h2>
    <a href="index.php">Accueil</a>
    <form method="POST">
    <label for="login">Pseudo</label>
       <input type="text" name ="login"/><br />
    <label for="prenom">Prénom</label>
       <input type="text" name ="prenom"/><br />
    <label for="nom">Nom</label>
       <input type="text" name ="nom"/><br />
    <label for="password">Mot de passe</label>
       <input type="password" name ="password"/><br />
    <input type="submit" value="S'inscrire" name="INS"/>
</form>
</body>
</html>

<?php

session_start();
require_once 'db.php';

if(isset($_POST['INS'])) {
    $login = $_POST['login'];
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $password = $_POST['password'];

    $insert = $pdo->prepare("INSERT INTO utilisateurs (login, prenom, nom, password) VALUES (?, ?, ?, ?)");
    $insert->execute([$login, $prenom, $nom, $password]);

    $_SESSION['user'] = [
            'login' => $login,
            'prenom' => $prenom,
            'nom' => $nom
        ];
        header('Location: connexion.php');
        exit();
        echo "Inscription réussie !";
}
?>