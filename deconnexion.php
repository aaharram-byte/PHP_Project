<?php

require_once "includes/config.php";
require_once "includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $_SESSION = [];
    session_destroy();
}

header("Location: index.php");
exit;
