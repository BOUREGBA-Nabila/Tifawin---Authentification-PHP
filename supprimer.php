<?php
session_start();
require "connexion.php";
require "journal.php";
if (!isset($_SESSION["id"])) {
    header("Location: inscription.php");
    exit;
}
$sql="DELETE FROM utilisateurs WHERE id=?";
$stmt=$pdo->prepare($sql);
$stmt->execute([$_SESSION['id']]);
session_unset();
session_destroy();
journaliser("SUPPRESSION DU COMPTE");
header("location:inscription.php");
exit;

?>