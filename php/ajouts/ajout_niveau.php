<?php 
session_start();
include("../connexion/connexion_bdd.php");

$codeNiveau = preg_replace("/\s+/"," ",$_POST["code_niveau"]);
$diplome = preg_replace("/\s+/"," ",$_POST["diplome"]);

$_SESSION["ajout_niveau"]["code_niveau"] = $codeNiveau;
$_SESSION["ajout_niveau"]["diplome"] = $diplome;

if(preg_match("/[^a-zA-Z0-9\s\']/", $codeNiveau)){
    $_SESSION["errformNiveau"]["code_niveau"] = "y";
};
if(preg_match("/[^a-zA-Z0-9\s']/", $diplome)){
    $_SESSION["errformNiveau"]["diplome"] = "y";
};

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM niveaux WHERE code_niveau = :code_niveau;");
$req->execute([
    "code_niveau"=>$codeNiveau
]);
$niveaux = $req->fetchAll();

if(isset($niveaux[0])){
    $_SESSION["errformNiveau"]["code_niveau_double"] = "y";
    header("location:../../pages/formulaires/form_niveau.php");
};

if(!isset($_SESSION["errformNiveau"]) && !isset($niveaux[0])){
    $reqin = $connex->prepare("INSERT INTO niveaux (code_niveau,diplome) VALUES (:code_niveau,:diplome);");
    $reqin->execute([
        "code_niveau"=>$codeNiveau,
        "diplome"=>$diplome
    ]);
    $_SESSION["succées_ajout"]["niveau"]= "y";
    unset($_SESSION["errformNiveau"]);
    unset($_SESSION["ajout_niveau"]);
    header("location:../../pages/formulaires/form_niveau.php");
}else{
    header("location:../../pages/formulaires/form_niveau.php");
};