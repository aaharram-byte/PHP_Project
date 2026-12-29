<?php

require_once "includes/config.php";
require_once "includes/auth.php";

$titrePage = "Contact";

$nom = "";
$email = "";
$message = "";
$erreurs = [];
$succes = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = champ("nom");
    $email = champ("email");
    $message = champ("message");

    // 1. Vérifier que le formulaire vient bien de notre site
    if (!hash_equals(jetonCsrf(), champ("csrf"))) {
        $erreurs[] = "Session expirée, veuillez renvoyer le formulaire.";
    }

    // 2. Vérifier les champs
    if ($nom === "") {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if ($email === "") {
        $erreurs[] = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }

    if ($message === "") {
        $erreurs[] = "Le message est obligatoire.";
    }

    // 3. Aucune erreur : confirmer et vider les champs
    if (empty($erreurs)) {
        $succes = true;
        $nom = $email = $message = "";
    }
}

require_once "includes/header.php";

?>

<h2>Contactez-nous</h2>

<?php if ($succes): ?>
    <p style="color: green;">Merci, votre message a bien été validé.</p>
<?php endif; ?>

<?php if (!empty($erreurs)): ?>
    <ul style="color: #b00020;">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">

    <label>Nom :</label><br>
    <input type="text" name="nom" value="<?= e($nom) ?>">

    <br><br>

    <label>Email :</label><br>
    <input type="email" name="email" value="<?= e($email) ?>">

    <br><br>

    <label>Message :</label><br>
    <textarea name="message"><?= e($message) ?></textarea>

    <br><br>

    <button type="submit">Envoyer</button>

</form>

<?php

require_once "includes/footer.php";

?>
