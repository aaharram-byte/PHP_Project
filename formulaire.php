<?php

// Sans id : ajout. Avec ?id=3 : modification.
require_once "includes/config.php";
require_once "includes/auth.php";
exigerAdmin();
require_once "includes/db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT) ?: null;
$titrePage = $id ? "Modifier un véhicule" : "Ajouter un véhicule";

$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll();
$etats = ["disponible", "loue", "maintenance"];
$v = ["categorie_id" => "", "modele" => "", "marque" => "", "prix_jour" => "",
      "disponibilite" => "disponible", "nouveau" => 0];
$erreurs = [];

if ($id) {
    $requete = $pdo->prepare("SELECT * FROM vehicules WHERE id = ?");
    $requete->execute([$id]);
    $v = $requete->fetch();
    if (!$v) {
        http_response_code(404);
        exit("Véhicule introuvable.");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $v = [
        "categorie_id" => champ("categorie_id"),
        "modele" => champ("modele"),
        "marque" => champ("marque"),
        "prix_jour" => str_replace(",", ".", champ("prix_jour")),
        "disponibilite" => champ("disponibilite"),
        "nouveau" => isset($_POST["nouveau"]) ? 1 : 0
    ];

    if (!in_array((int) $v["categorie_id"], array_map("intval", array_column($categories, "id")), true)) {
        $erreurs[] = "Choisissez une catégorie.";
    }
    if ($v["modele"] === "" || mb_strlen($v["modele"]) > 100) {
        $erreurs[] = "Le modèle est obligatoire (100 caractères maximum).";
    }
    if ($v["marque"] === "" || mb_strlen($v["marque"]) > 80) {
        $erreurs[] = "La marque est obligatoire (80 caractères maximum).";
    }
    if (!is_numeric($v["prix_jour"]) || $v["prix_jour"] <= 0 || $v["prix_jour"] > 999999) {
        $erreurs[] = "Le prix doit être un nombre positif.";
    }
    if (!in_array($v["disponibilite"], $etats, true)) {
        $erreurs[] = "Disponibilité non valide.";
    }

    if (empty($erreurs)) {
        $valeurs = [(int) $v["categorie_id"], $v["modele"], $v["marque"],
                    $v["prix_jour"], $v["disponibilite"], $v["nouveau"]];

        if ($id) {
            $sql = "UPDATE vehicules SET categorie_id = ?, modele = ?, marque = ?,
                    prix_jour = ?, disponibilite = ?, nouveau = ? WHERE id = ?";
            $valeurs[] = $id;
        } else {
            $sql = "INSERT INTO vehicules
                    (categorie_id, modele, marque, prix_jour, disponibilite, nouveau)
                    VALUES (?, ?, ?, ?, ?, ?)";
        }

        $pdo->prepare($sql)->execute($valeurs);
        header("Location: vehicules.php");
        exit;
    }
}

require_once "includes/header.php";

?>

<h2><?= e($titrePage) ?></h2>

<?php foreach ($erreurs as $erreur): ?>
    <p style="color: #b00020;"><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="POST">
    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">

    <label>Catégorie :</label><br>
    <select name="categorie_id">
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c["id"] ?>" <?= $c["id"] == $v["categorie_id"] ? "selected" : "" ?>>
                <?= e($c["nom"]) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Modèle :</label><br>
    <input type="text" name="modele" value="<?= e($v["modele"]) ?>">
    <br><br>

    <label>Marque :</label><br>
    <input type="text" name="marque" value="<?= e($v["marque"]) ?>">
    <br><br>

    <label>Prix par jour (DH) :</label><br>
    <input type="text" name="prix_jour" value="<?= e((string) $v["prix_jour"]) ?>">
    <br><br>

    <label>Disponibilité :</label><br>
    <select name="disponibilite">
        <?php foreach ($etats as $etat): ?>
            <option value="<?= e($etat) ?>" <?= $etat === $v["disponibilite"] ? "selected" : "" ?>>
                <?= e($etat) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label><input type="checkbox" name="nouveau" style="width: auto;" <?= $v["nouveau"] ? "checked" : "" ?>> Nouveau</label>
    <br><br>

    <button type="submit">Enregistrer</button>
</form>

<?php require_once "includes/footer.php"; ?>
