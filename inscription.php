<?php
require "connexion.php";
require "journal.php";
$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];
    $nom = $_POST["nom"];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($mdp) < 8) {
        $erreur = 'Champs invalides';
    }
    $hash = password_hash($mdp, PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES(?, ?, ?)";
    $smts = $pdo->prepare($sql);
    $smts->execute([$nom, $email, $hash]);

    $emailExist = $pdo->query("SELECT email FROM utilisateurs");
    if ($emailExist === $email) {
        $erreur = "Cet e-mail est déjà utilisé ";
        exit;
    }
    journaliser("INSCREPTION ||" . $email);
    header("location:login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un compte · Tifawin</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="auth">
        <section class="scene" aria-hidden="true">
            <div class="wordmark">tifawin</div>
            <div class="lantern"><i></i></div>
            <p>Une adresse e-mail, un mot de passe, et la lumière est faite.</p>
        </section>

        <section class="panel">
            <div class="panel-inner">
                <h1>Créer un compte</h1>
                <p class="sous">Quelques secondes suffisent.</p>

                <?php if ($erreur !== "") { ?>
                    <p class="msg erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p>
                <?php } ?>

                <form method="POST" action="inscription.php">
                    <div class="field">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" required autofocus>
                    </div>
                    <div class="field">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" placeholder="nom@exemple.com" required>
                    </div>
                    <div class="field">
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp" name="mdp" minlength="8" required>
                        <p class="hint">8 caractères minimum.</p>
                    </div>
                    <button type="submit" class="btn">Créer mon compte</button>
                </form>

                <p class="alt">Déjà inscrit ? <a href="login.php"> Se connecter</a></p>
            </div>
        </section>
    </main>
</body>

</html>