<?php

require_once "includes/config.php";
require_once "includes/donnees.php";
require_once "includes/fonctions.php";

$titrePage = "Notre Flotte";

require_once "includes/header.php";

?>

<h2>Notre flotte de véhicules</h2>

<p>Nombre total de véhicules : <?= count($vehicules) ?></p>

<?php

$listeCategories = categories($vehicules);

$total = 0;

foreach ($listeCategories as $categorie) {

    echo "<h3>" . e($categorie) . "</h3>";

    $vehiculesCategorie = vehiculesParCategorie($vehicules, $categorie);

    ?>

    <table>

        <tr>
            <th>Modèle</th>
            <th>Marque</th>
            <th>Prix / Jour</th>
            <th>Disponibilité</th>
        </tr>

        <?php

        foreach ($vehiculesCategorie as $vehicule) {

            $total = $total + $vehicule["prix"];

            ?>

            <tr>

                <td>
                    <?= e($vehicule["modele"]) ?>

                    <?php
                    if ($vehicule["nouveau"] == true) {
                        echo "<span class='nouveau'>Nouveau</span>";
                    }
                    ?>
                </td>

                <td><?= e($vehicule["marque"]) ?></td>

                <td><?= formaterPrix($vehicule["prix"]) ?></td>

                <td><?= libelleDisponibilite($vehicule["disponibilite"]) ?></td>

            </tr>

            <?php

        }

        ?>

    </table>

    <?php

}

$moyenne = count($vehicules) > 0 ? $total / count($vehicules) : 0;
?>

<h3>Prix moyen de location : <?= formaterPrix($moyenne) ?></h3>

<?php

require_once "includes/footer.php";

?>