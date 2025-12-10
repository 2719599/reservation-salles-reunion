<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location: reservations.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Connexion</h2>

<form method="post" action="login.php">
    <label>Utilisateur :</label>
    <input type="text" name="username" required>

    <label>Mot de passe :</label>
    <input type="password" name="password" required>

    <button type="submit">Se connecter</button>
</form>
</body>
</html>
