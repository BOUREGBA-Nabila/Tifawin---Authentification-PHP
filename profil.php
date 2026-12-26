<?php
session_start();
require "connexion.php";
require "journal.php";

if(!isset($_SESSION['id'])){
    header("location:login.php");
    exit;
}

$message = "";
$typeMessage = "";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $newMdp  = $_POST["newMdp"];
    if (strlen($newMdp) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
        $typeMessage = "erreur";
    }else{
        $hash = password_hash($newMdp, PASSWORD_DEFAULT);
        $sql = "UPDATE utilisateurs SET mot_de_passe=? where id=?";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([$hash, $_SESSION['id']]);
        journaliser("Modifier mot de pass");

        $message = "Mot de passe modifié avec succès.";
        $typeMessage = "succes";
    }

}


$sql="SELECT nom, email, cree_le FROM utilisateurs WHERE id=?";
$stmt= $pdo->prepare($sql);
$stmt->execute([$_SESSION['id']]);

$user=$stmt->fetchAll(PDO::FETCH_ASSOC);

/* Journal : on lit les dernières lignes et on prépare l'affichage */
$lignesJournal = [];
$fichierJournal = 'logs/connexions.log';
if(is_file($fichierJournal) && is_readable($fichierJournal)){
    $toutes = file($fichierJournal, FILE_IGNORE_NEW_LINES);
    $lignesJournal = array_reverse(array_slice($toutes, -5));
}

/* Découpe "date || action || email" et choisit la couleur de l'étiquette */
function lireLigne(string $ligne): array {
    $parts = explode("||", $ligne);
    $date  = trim($parts[0] ?? "");
    $action = trim($parts[1] ?? "");
    $qui   = trim($parts[2] ?? "");
    $up = strtoupper($action);
    if (str_contains($up, "ECHEC") || str_contains($up, "SUPPRESSION")) { $classe = "bad"; }
    elseif (str_contains($up, "MODIFIER") || str_contains($up, "LOGOUT")) { $classe = "warn"; }
    elseif (str_contains($up, "INSCR")) { $classe = "info"; }
    else { $classe = "ok"; }
    return [$date, $action, $qui, $classe];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon espace · Tifawin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="top">
    <nav>
        <span class="wordmark-sm">tifawin</span>
        <a class="quitter" href="logout.php">Déconnexion</a>
    </nav>
</header>

<main class="page">
    <h1>Bienvenue dans votre espace</h1>

    <?php if ($message !== "") { ?>
        <p class="msg <?php echo $typeMessage; ?>" role="status"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <div class="grid">

        <?php foreach($user as $key){ ?>
        <section class="card identite">
            <div class="tete">
                <div class="avatar"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($key['nom'], 0, 1))); ?></div>
                <div>
                    <strong><?php echo htmlspecialchars($key['nom']); ?></strong>
                    Membre Tifawin
                </div>
            </div>
            <dl>
                <dt>Nom</dt>
                <dd><?php echo htmlspecialchars($key['nom']); ?></dd>
                <dt>E-mail</dt>
                <dd><?php echo htmlspecialchars($key['email']); ?></dd>
                <dt>Date d'inscription</dt>
                <dd><?php echo htmlspecialchars($key['cree_le']); ?></dd>
            </dl>
        </section>
        <?php } ?>

        <section class="card mdp">
            <h2>Changer le mot de passe</h2>
            <form method="POST" action="profil.php">
                <div class="field">
                    <label for="newMdp">Nouveau mot de passe</label>
                    <input type="password" id="newMdp" name="newMdp" minlength="8" required>
                    <p class="hint">8 caractères minimum.</p>
                </div>
                <button type="submit" class="btn">Modifier</button>
            </form>
        </section>

        <section class="card journal">
            <h2>Dernières activités</h2>
            <?php if (count($lignesJournal) > 0) { ?>
            <ol>
                <?php foreach($lignesJournal as $ligne){
                    [$date, $action, $qui, $classe] = lireLigne($ligne); ?>
                    <li>
                        <time><?php echo htmlspecialchars($date); ?></time>
                        <span class="tag <?php echo $classe; ?>"><?php echo htmlspecialchars($action); ?></span>
                        <span class="qui"><?php echo htmlspecialchars($qui); ?></span>
                    </li>
                <?php } ?>
            </ol>
            <?php } else { ?>
                <p class="vide">Aucune activité pour le moment.</p>
            <?php } ?>
        </section>

        <section class="card danger">
            <div>
                <h2>Supprimer mon compte</h2>
                <p>Cette action est définitive.</p>
            </div>
            <form method="post" action="supprimer.php" onsubmit="return confirm('Supprimer définitivement votre compte ?');">
                <button type="submit" class="btn danger">Supprimer mon compte</button>
            </form>
        </section>

    </div>
</main>

</body>
</html>
