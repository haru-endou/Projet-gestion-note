<?php 
session_start();
include("../connexion/connexion_bdd.php");
$id=$_GET["id"];
                            $connex2 = $connexion_bdd;
                            $requeteSupp = $connex2->prepare("DELETE FROM parcours WHERE id_parcour = :id_parcour;");
                            $requeteSupp->execute(["id_parcour"=>$id]);
                            $_SESSION["succées_supp"]["parcour"] ="y";
header("location:../../pages/formulaires/form_parcour.php");
?>