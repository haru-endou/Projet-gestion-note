<?php
include("connexion_bdd.php");
$cod=$_GET["codeS"];
                            $connex2 = $connexion_bdd;
                            $requeteSupp = $connex2->prepare("DELETE FROM lasession WHERE code_session = :cd");
                            $requeteSupp->execute(["cd"=>$cod]);
header("location:../pages/form_session.php");
?>