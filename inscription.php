<?php

require_once "includes/config.php";
require_once "includes/auth.php";
require_once "includes/db.php";

$titrePage = "Inscription";
$nom = "";
$email = "";
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $nom = champ("nom");
    $email = champ("email");
    $motDePasse = $_POST["mot_de_passe"] ?? "";

    if ($nom === "" || mb_strlen($nom) > 100) {
        $erreurs[] = "Le nom est obligatoire (100 caractères maximum).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    if (!is_string($motDePasse) || strlen($motDePasse) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if (empty($erreurs)) {
        $requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $requete->execute([$email]);

        if ($requete->fetch()) {
            $erreurs[] = "Cet email est déjà utilisé.";
        } else {
            $requete = $pdo->prepare(
                "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'membre')"
            );
            $requete->execute([$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]);
            header("Location: connexion.php");
            exit;
        }
    }
}

require_once "includes/header.php";

?>

<h2>Inscription</h2>

<?php foreach ($erreurs as $erreur): ?>
    <p style="color: #b00020;"><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="POST">
    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">

    <label>Nom :</label><br>
    <input type="text" name="nom" value="<?= e($nom) ?>">
    <br><br>

    <label>Email :</label><br>
    <input type="email" name="email" value="<?= e($email) ?>">
    <br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="mot_de_passe">
    <br><br>

    <button type="submit">Créer mon compte</button>
</form>

<?php require_once "includes/footer.php"; ?>
