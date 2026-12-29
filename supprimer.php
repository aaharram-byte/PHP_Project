<?php

require_once "includes/config.php";
require_once "includes/auth.php";
exigerAdmin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    require_once "includes/db.php";

    $requete = $pdo->prepare("DELETE FROM vehicules WHERE id = ?");
    $requete->execute([(int) champ("id")]);
}

header("Location: vehicules.php");
exit;
