<?php

require_once "includes/config.php";
require_once "includes/donnees.php";
require_once "includes/fonctions.php";

$titrePage = "Nouveautes";

require_once "includes/header.php";

?>

<h2>Nos dernières nouveautés</h2>

<table>

    <tr>
        <th>Modèle</th>
        <th>Marque</th>
        <th>Prix / Jour</th>
    </tr>

    <?php

    foreach ($vehicules as $vehicule) {

        if ($vehicule["nouveau"] == true) {

            ?>

            <tr>
                <td><?= e($vehicule["modele"]) ?></td>
                <td><?= e($vehicule["marque"]) ?></td>
                <td><?= formaterPrix($vehicule["prix"]) ?></td>
            </tr>

            <?php

        }

    }

    ?>

</table>

<?php

require_once "includes/footer.php";

?>