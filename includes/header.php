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
$pageCourante = basename($_SERVER['SCRIPT_NAME']);

foreach ($menu as $fichier => $libelle) {
    if ($pageCourante == $fichier) {
        echo "<a class='actif' href='$fichier'>$libelle</a>";
    } else {
        echo "<a href='$fichier'>$libelle</a>";
    }
}
?>
</nav>

<main
