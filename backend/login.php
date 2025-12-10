<?php
session_start();

$username = $_POST["username"];
$password = $_POST["password"];

// utilisateur fictif (pour le mini-projet)
if ($username === "admin" && $password === "admin") {
    $_SESSION["user"] = $username;
    header("Location: reservations.php");
    exit();
}

echo "Identifiants incorrects";
