<?php

require_once __DIR__ . "/fonctions.php";

// Jeton CSRF de la session
function jetonCsrf(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// Arrêter si le jeton envoyé est faux
function verifierCsrf(): void
{
    $jeton = $_POST["csrf"] ?? "";
    if (!is_string($jeton) || !hash_equals(jetonCsrf(), $jeton)) {
        http_response_code(403);
        exit("Requête refusée. Revenez en arrière et rechargez la page.");
    }
}

// Lire un champ POST sans les espaces autour
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? "";
    return is_string($valeur) ? trim($valeur) : "";
}

function exigerConnexion(): void
{
    if (empty($_SESSION["utilisateur"])) {
        header("Location: connexion.php");
        exit;
    }
}

function exigerAdmin(): void
{
    exigerConnexion();
    if ($_SESSION["utilisateur"]["role"] !== "admin") {
        http_response_code(403);
        exit("Accès réservé à l'administrateur.");
    }
}
