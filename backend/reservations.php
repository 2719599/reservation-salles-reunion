<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

$reservations = $_SESSION["reservations"] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Réservations</title>
</head>
<body>

<h2>Bienvenue <?php echo $_SESSION["user"]; ?></h2>
<a href="logout.php">Déconnexion</a>

<h3>Réserver une salle</h3>
<form method="post" action="reserve.php">
    Salle: <input name="salle" required>
    Date: <input type="date" name="date" required>
    Heure: <input type="time" name="heure" required>
    <button type="submit">Réserver</button>
</form>

<h3>Réservations existantes</h3>
<ul>
<?php foreach ($reservations as $r): ?>
    <li><?= $r["salle"] ?> - <?= $r["date"] ?> à <?= $r["heure"] ?></li>
<?php endforeach; ?>
</ul>

</body>
</html>
