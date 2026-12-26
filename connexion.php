<?php
$user = "root";
$dns = "mysql:host=localhost;dbname=tifawin;charset=utf8mb4";
$mdp = "";
$options = [ 
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]; 

try{
    $pdo = new PDO ($dns, $user, $mdp);
}catch(PDOException $e){
    die("Erreur de connexion: ". $e->getMessage());

}

?>