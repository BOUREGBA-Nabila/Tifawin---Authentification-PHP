<?php
session_start();
require "connexion.php";
require "journal.php";
$erreur = "";
if(isset($_SESSION['id'])){
    header("location:profil.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $mdp = $_POST["password"];

    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user=$stmt->fetch();

    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
    session_regenerate_id(true);
    $_SESSION['id'] = $user['id'];
    journaliser("CONNEXION || " . $email);
    header('Location: profil.php');
    exit;
    }
    $erreur = 'E-mail ou mot de passe incorrect.';
    journaliser("ECHEC || " . $email);

}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · Tifawin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="auth">
    <section class="scene" aria-hidden="true">
        <div class="wordmark">tifawin</div>
        <div class="lantern"><i></i></div>
        <p>Votre espace, allumé en un instant.</p>
    </section>

    <section class="panel">
        <div class="panel-inner">
            <h1>Connexion</h1>
            <p class="sous">Entrez vos identifiants pour retrouver votre espace.</p>

            <?php if ($erreur !== "") { ?>
                <p class="msg erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p>
            <?php } ?>

            <form action="login.php" method="POST">
                <div class="field">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="nom@exemple.com" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn">Se connecter</button>
            </form>

            <p class="alt">Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
        </div>
    </section>
</main>
</body>
</html>
