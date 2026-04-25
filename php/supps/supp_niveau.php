<?php 
session_start();
include("../connexion/connexion_bdd.php");
$id=$_GET["id"];
                            $connex2 = $connexion_bdd;
                            $requeteSupp = $connex2->prepare("DELETE FROM niveaux WHERE id_niveau = :id_niveau;");
                            $requeteSupp->execute(["id_niveau"=>$id]);
                            $_SESSION["succées_supp"]["niveau"] ="y";
header("location:../../pages/formulaires/form_niveau.php");
?>