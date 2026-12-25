<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? "", ENT_QUOTES, 'UTF-8');
}

function categories($vehicules) {
    $cats = [];
    foreach ($vehicules as $v) {
        if (!in_array($v["categorie"], $cats)) {
            $cats[] = $v["categorie"];
        }
    }
    return $cats;
}

function vehiculesParCategorie($vehicules, $categorie) {
    $resultat = [];
    foreach ($vehicules as $v) {
        if ($v["categorie"] == $categorie) {
            $resultat[] = $v;
        }
    }
    return $resultat;
}

function formaterPrix($prix) {
    return number_format($prix, 2, ',', ' ') . " DH";
}

function libelleDisponibilite($stock) {
    if ($stock > 0) {
        return "Disponible ($stock)";
    }
    return "Indisponible";
}


