<?php
session_start();

include("../connexion/connexion_bdd.php");

$nomParcour = preg_replace("/\s+/"," ",$_POST["nom_parcour"]);
$codeParcour = preg_replace("/\s+/"," ",$_POST["code_parcour"]);
$filiereParcour = $_POST["filiere_parcour"];
$idParcour = $_POST["id_parcour"];

$_SESSION["modif_parcour"]["nom_parcour"] = $nomParcour;
$_SESSION["modif_parcour"]["code_parcour"] = $codeParcour;
$_SESSION["modif_parcour"]["filiere_parcour"] = $filiereParcour;

if(preg_match("/[^a-zA-Z0-9\s\']/",$nomParcour)){
    $_SESSION["errmodifParcour"]["nom_parcour"] = "y";
};

if(preg_match("/[^a-zA-Z0-9\s\']/",$codeParcour)){
    $_SESSION["errmodifParcour"]["code_parcour"] = "y";
};

$connex = $connexion_bdd;
$requete = $connex->prepare("SELECT * FROM parcours WHERE (nom_parcour= :nom_parcour OR code_parcour = :code_parcour) AND NOT id_parcour = :id_parcour;");
$requete->execute([
    "nom_parcour"=>$nomParcour,
    "code_parcour"=>$codeParcour,
    "id_parcour"=>$idParcour
]);

$parcour = $requete->fetchAll();

if(isset($parcour[0])){
    if($parcour[0]["nom_parcour"] == $nomParcour){
        $_SESSION["errmodifParcour"]["nom_parcour_double"]="y";
    }else if ($parcour[0]["code_parcour"] == $codeParcour){
        $_SESSION["errmodifParcour"]["code_parcour_double"]="y";
    };
    header("location:../modifs/modif_parcour.php?id=" . $idParcour);
};


if(!isset($_SESSION["errmodifParcour"])&& !isset($parcour[0])){
    $req = $connexion_bdd->prepare("UPDATE parcours SET nom_parcour = :nom_parcour,code_parcour = :code_parcour,id_filiere = :id_filiere WHERE id_parcour = :id_parcour ;");
    $req->execute([
        "nom_parcour"=> $nomParcour,
        "code_parcour"=> $codeParcour,
        "id_filiere"=> $filiereParcour,
        "id_parcour"=> $idParcour
    ]);
    $_SESSION["succées_modif"]["parcour"] = "y";
    unset($_SESSION["errmodifParcour"]);
    unset($_SESSION["modif_parcour"]);
    header("location:../../pages/formulaires/form_parcour.php");
}else{
    header("location:../modifs/modif_parcour.php?id=" . $idParcour);
};
