<?php

require_once "includes/config.php";
require_once "includes/auth.php";
exigerAdmin();
require_once "includes/db.php";

$titrePage = "Gestion des véhicules";

$vehicules = $pdo->query(
    "SELECT v.*, c.nom AS categorie
     FROM vehicules v JOIN categories c ON c.id = v.categorie_id
     ORDER BY v.id"
)->fetchAll();

require_once "includes/header.php";

?>

<h2>Gestion des véhicules</h2>

<p><a href="formulaire.php">Ajouter un véhicule</a></p>

<table>
    <tr>
        <th>Modèle</th><th>Marque</th><th>Catégorie</th>
        <th>Prix / Jour</th><th>Disponibilité</th><th>Actions</th>
    </tr>

    <?php foreach ($vehicules as $v): ?>
        <tr>
            <td><?= e($v["modele"]) ?></td>
            <td><?= e($v["marque"]) ?></td>
            <td><?= e($v["categorie"]) ?></td>
            <td><?= e(formaterPrix($v["prix_jour"])) ?></td>
            <td><?= e($v["disponibilite"]) ?></td>
            <td>
                <a href="formulaire.php?id=<?= (int) $v["id"] ?>">Modifier</a>

                <form method="POST" action="supprimer.php"
                      onsubmit="return confirm('Supprimer ce véhicule ?');">
                    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $v["id"] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once "includes/footer.php"; ?>
