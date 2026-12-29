<?php

// Masquer les erreurs techniques aux visiteurs (elles vont dans le journal PHP)
ini_set("display_errors", "0");
ini_set("log_errors", "1");

// Session nécessaire pour le jeton CSRF
session_start();

date_default_timezone_set("Africa/Casablanca");

define("NOM_SITE", "Location de Voiture EL BRAHMI");
define("SLOGAN", "Votre partenaire mobilité pour tous vos déplacements");

$menu = [
    "index.php" => "Accueil",
    "catalogue.php" => "Notre Flotte",
    "apropos.php" => "À propos",
    "contact.php" => "Contact",
    "nouveautes.php" => "Nouveautés"
];

?>