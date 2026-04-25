<?php
session_start();

include("../connexion/connexion_bdd.php");

$nomParcour = preg_replace("/\s+/"," ",$_POST["nom_parcour"]);
$codeParcour = preg_replace("/\s+/"," ",$_POST["code_parcour"]);
$filiereParcour = $_POST["filiere_parcour"];

$_SESSION["ajout_parcour"]["nom_parcour"] = $nomParcour;
$_SESSION["ajout_parcour"]["code_parcour"] = $codeParcour;
$_SESSION["ajout_parcour"]["filiere_parcour"] = $filiereParcour;

if(preg_match("/[^a-zA-Z0-9\s\']/",$nomParcour)){
    $_SESSION["errformParcour"]["nom_parcour"] = "y";
};

if(preg_match("/[^a-zA-Z0-9\s\']/",$codeParcour)){
    $_SESSION["errformParcour"]["code_parcour"] = "y";
};

$connex = $connexion_bdd;
$requete = $connex->prepare("SELECT * FROM parcours WHERE nom_parcour= :nom_parcour OR code_parcour = :code_parcour;");
$requete->execute([
    "nom_parcour"=>$nomParcour,
    "code_parcour"=>$codeParcour
]);

$parcour = $requete->fetchAll();

if(isset($parcour[0])){
    if($parcour[0]["nom_parcour"] == $nomParcour){
        $_SESSION["errformParcour"]["nom_parcour_double"]="y";
    }else if ($parcour[0]["code_parcour"] == $codeParcour){
        $_SESSION["errformParcour"]["code_parcour_double"]="y";
    };
    header("location:../../pages/formulaires/form_parcour.php");
};


if(!isset($_SESSION["errformParcour"])&& !isset($parcour[0])){
    $req = $connexion_bdd->prepare("INSERT INTO parcours (nom_parcour,code_parcour,id_filiere) VALUES (:nom_parcour, :code_parcour , :id_filiere);");
    $req->execute([
        "nom_parcour"=> $nomParcour,
        "code_parcour"=> $codeParcour,
        "id_filiere"=> $filiereParcour
    ]);
    $_SESSION["succées_ajout"]["parcour"] = "y";
    unset($_SESSION["errformParcour"]);
    unset($_SESSION["ajout_parcour"]);
    header("location:../../pages/formulaires/form_parcour.php");
}else{
    header("location:../../pages/formulaires/form_parcour.php");
};
