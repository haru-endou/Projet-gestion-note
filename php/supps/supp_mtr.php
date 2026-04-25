<?php
session_start();
include("../connexion/connexion_bdd.php");
$id=$_GET["id"];
    $connex2 = $connexion_bdd;
    $requeteSupp = $connex2->prepare("DELETE FROM matieres WHERE id_matiere = :id_matiere");
    $requeteSupp->execute(["id_matiere"=>$id]);
    $_SESSION["succées_supp"]["matiere"] = "y";
header("location:../../pages/formulaires/form_matiere.php");
?>