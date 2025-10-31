<?php
session_start();
require_once 'db.php';

if(!isset($_SESSION['prenom'])) {
    header('Location: admin.php');
    exit();
}

if(isset($_GET['supprime']) AND !empty($_GET['supprime'])) {
    $supprime = (int) $_GET['supprime'];

    $req = $pdo->prepare('DELETE FROM utilisateurs WHERE id = ?');
    $req->execute(array($supprime));
}
$recupUsers = $pdo->query('SELECT * FROM utilisateurs');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
</head>
<body>
    <h2>GG <?php echo $_SESSION['prenom']; ?> </h2>
    <table>
        <thead>
            <tr>
                <td>Pseudo</td>
                <td>Prenom</td>
                <td>Nom</td>
            </tr>
        </thead>
        <tbody>
            <?php while($user = $recupUsers->fetch()): ?>
            <tr>
                <td><?php echo $user['login']; ?></td>
                <td><?php echo $user['prenom']; ?></td>
                <td><?php echo $user['nom']; ?></td>
                <td> - <a href="admin.php?supprime=<?= $user['id'] ?>">Supprimer</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
        <a href="profil.php?action=logout">Deconnexion</a>
</body>
</html>

<?php

if(isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>