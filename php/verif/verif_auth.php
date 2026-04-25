<?php
session_start();
$mdp = "ecolepas";
$user = "directeur";
$mdpUser= $_POST["mdp"];
$nomUser = preg_replace("/\s+/"," ",$_POST["nomUser"]);

$_SESSION["auth"]["nomUser"]= $nomUser;


if($nomUser != $user ){
    $_SESSION["err"]["nomU"] = "y";
};

if($mdpUser != $mdp){
    $_SESSION["err"]["nomU"] = "y";
};
if(isset($_SESSION["err"])){
    header("location:../../pages/authentification/authentification.php");
}else{
    unset($_SESSION["err"]);
    unset($_SESSION["auth"]);
    header("location:../../pages/menu_principale.php");
};
 ?>