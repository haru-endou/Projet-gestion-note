<?php
session_start();
include("../connexion/connexion_bdd.php");
$id=$_GET["id"];
                            $connex2 = $connexion_bdd;
                            $requeteSupp = $connex2->prepare("DELETE FROM filieres WHERE id_filiere = :id");
                            $requeteSupp->execute(["id"=>$id]);
                            $_SESSION["succées_supp"]["filiere"] ="y";
header("location:../../pages/formulaires/form_filiere.php");
?>