<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>
    <h2>Connexion</h2>
    <a href="index.php">Accueil</a>
    <form method="POST">
    <label for="login">Pseudo</label>
       <input type="text" name ="login"/><br />
    <label for="password">Mot de passe</label>
       <input type="password" name ="password"/><br />
    <input type="submit" value="Se connecter" name="CON"/>
</form>
</body>
</html>

<?php

session_start();
require_once 'db.php';

if(isset($_POST['CON'])) {
  $login = $_POST['login'];
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ? AND password = ?");
  $stmt->execute([$login, $password]);
  $user = $stmt->fetch();

  if($user) {

    if($user['login'] == "admin") {
    $_SESSION['login'] = $user['login'];
    $_SESSION['prenom'] = $user['prenom'];
    $_SESSION['nom'] = $user['nom'];
    header('Location: admin.php');
    exit();
  }
    else {
      $_SESSION['id'] = $user['id'];
    $_SESSION['login'] = $user['login'];
    $_SESSION['prenom'] = $user['prenom'];
    $_SESSION['nom'] = $user['nom'];
    header('Location: profil.php');
    exit();
  }
}
  else {
    echo "Identifiants incorrects";
  }
}

?>