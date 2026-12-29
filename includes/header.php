<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= $titrePage ?> - <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1><?= NOM_SITE ?></h1>
    <p><?= SLOGAN ?></p>
</header>

<nav>
<?php
require_once __DIR__ . "/auth.php";
$pageCourante = basename($_SERVER['SCRIPT_NAME']);

foreach ($menu as $fichier => $libelle) {
    if ($pageCourante == $fichier) {
        echo "<a class='actif' href='$fichier'>$libelle</a>";
    } else {
        echo "<a href='$fichier'>$libelle</a>";
    }
}

if (empty($_SESSION["utilisateur"])) {
    echo "<a href='connexion.php'>Connexion</a>";
    echo "<a href='inscription.php'>Inscription</a>";
} else {
    if ($_SESSION["utilisateur"]["role"] === "admin") {
        echo "<a href='vehicules.php'>Gestion</a>";
    }
    echo "<form method='POST' action='deconnexion.php' style='display:inline'>";
    echo "<input type='hidden' name='csrf' value='" . htmlspecialchars(jetonCsrf()) . "'>";
    echo "<button type='submit'>Déconnexion</button></form>";
}
?>
</nav>

<main>
