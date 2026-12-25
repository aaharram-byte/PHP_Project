<?php

require_once "includes/config.php";

$titrePage = "Contact";

require_once "includes/header.php";

?>

<h2>Contactez-nous</h2>

<form method="POST">

    <label>Nom :</label><br>
    <input type="text" name="nom">

    <br><br>

    <label>Email :</label><br>
    <input type="email" name="email">

    <br><br>

    <label>Message :</label><br>
    <textarea name="message"></textarea>

    <br><br>

    <button type="submit">Envoyer</button>

</form>

<?php

require_once "includes/footer.php";

?>