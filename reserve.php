<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

$_SESSION["reservations"][] = [
    "salle" => $_POST["salle"],
    "date" => $_POST["date"],
    "heure" => $_POST["heure"],
];

header("Location: reservations.php");
