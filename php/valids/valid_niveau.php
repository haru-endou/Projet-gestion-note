<?php 
session_start();
include("../connexion/connexion_bdd.php");

$codeNiveau = preg_replace("/\s+/"," ",$_POST["code_niveau"]);
$diplome = preg_replace("/\s+/"," ",$_POST["diplome"]);
$idNiveau = $_POST["id_niveau"];

$_SESSION["modif_niveau"]["code_niveau"] = $codeNiveau;
$_SESSION["modif_niveau"]["diplome"] = $diplome;

if(preg_match("/[^a-zA-Z0-9\s\']/", $codeNiveau)){
    $_SESSION["errmodifNiveau"]["code_niveau"] = "y";
};
if(preg_match("/[^a-zA-Z0-9\s']/", $diplome)){
    $_SESSION["errmodifNiveau"]["diplome"] = "y";
};

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM niveaux WHERE code_niveau = :code_niveau AND NOT id_niveau = :id_niveau;");
$req->execute([
    "code_niveau"=>$codeNiveau,
    "id_niveau"=>$idNiveau
]);
$niveaux = $req->fetchAll();

if(isset($niveaux[0])){
    $_SESSION["errmodifNiveau"]["code_niveau_double"] = "y";
    header("location:../modifs/modif_niveau.php?id=" . $idNiveau);
};

if(!isset($_SESSION["errmodifNiveau"]) && !isset($niveaux[0])){
    $reqin = $connex->prepare("UPDATE niveaux SET code_niveau = :code_niveau ,diplome = :diplome WHERE id_niveau = :id_niveau ;");
    $reqin->execute([
        "code_niveau"=>$codeNiveau,
        "diplome"=>$diplome,
        "id_niveau"=> $idNiveau
    ]);

    $_SESSION["succées_modif"]["niveau"]= "y";
    unset($_SESSION["errmodifNiveau"]);
    unset($_SESSION["modif_niveau"]);
    header("location:../../pages/formulaires/form_niveau.php");
}else{
    header("location:../modifs/modif_niveau.php?id=" . $idNiveau);
};