<?php
session_start();
include("../connexion/connexion_bdd.php");
$id=$_GET["id"];
                            $connex2 = $connexion_bdd;
                            $requeteSupp = $connex2->prepare("DELETE FROM etudiants WHERE id_etd = :ed");
                            $requeteSupp->execute(["ed"=>$id]);
                            $_SESSION["succées_supp"]["etd"] = "y";
header("location:../../pages/formulaires/form_etudiant.php");
?>