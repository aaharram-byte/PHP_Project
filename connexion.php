<?php

require_once "includes/config.php";
require_once "includes/auth.php";
require_once "includes/db.php";

$titrePage = "Connexion";
$email = "";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $email = champ("email");
    $motDePasse = $_POST["mot_de_passe"] ?? "";

    $requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $requete->execute([$email]);
    $utilisateur = $requete->fetch();

    if ($utilisateur && is_string($motDePasse) && password_verify($motDePasse, $utilisateur["mot_de_passe"])) {
        session_regenerate_id(true);
        $_SESSION["utilisateur"] = [
            "id" => $utilisateur["id"],
            "nom" => $utilisateur["nom"],
            "role" => $utilisateur["role"]
        ];
        header("Location: " . ($utilisateur["role"] === "admin" ? "vehicules.php" : "index.php"));
        exit;
    }

    $erreur = "Email ou mot de passe incorrect.";
}

require_once "includes/header.php";

?>

<h2>Connexion</h2>

<?php if ($erreur !== ""): ?>
    <p style="color: #b00020;"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">

    <label>Email :</label><br>
    <input type="email" name="email" value="<?= e($email) ?>" required>
    <br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="mot_de_passe" required>
    <br><br>

    <button type="submit">Se connecter</button>
</form>

<?php require_once "includes/footer.php"; ?>
