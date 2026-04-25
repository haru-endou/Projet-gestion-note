<?php
session_start();
include("../connexion/connexion_bdd.php");

$connex = $connexion_bdd;
$nom = preg_replace("/\s+/"," ",$_POST["nom_etd"]);
$prenom = preg_replace("/\s+/"," ",$_POST["prenom_etd"]);
$date_naissance = $_POST["dtns_etd"];
$adresse = preg_replace("/\s+/"," ",$_POST["adresse_etd"]);
$parcour = $_POST["parcour_etd"];
$niv = $_POST["niveau_etd"];

$_SESSION["ajout_etd"]["nom_etd"]= $nom;
$_SESSION["ajout_etd"]["prenom_etd"]= $prenom;
$_SESSION["ajout_etd"]["dtns_etd"]= $date_naissance;
$_SESSION["ajout_etd"]["adresse_etd"]= $adresse;
$_SESSION["ajout_etd"]["parcour_etd"]= $parcour;
$_SESSION["ajout_etd"]["niveau_etd"]= $niv;

if(preg_match("/[^a-zA-Z\s\']/",$nom)){
        $_SESSION["errformEtd"]["nom_etd"]="y";};
if(preg_match("/[^a-zA-Z\s\']/",$prenom)){
        $_SESSION["errformEtd"]["prenom_etd"]="y";
};
if(preg_match("/[^a-zA-Z0-9\s\']/",$adresse)){
        $_SESSION["errformEtd"]["adresse_etd"]="y";
};

$req = $connex->prepare("SELECT * FROM etudiants WHERE nom_etd= :nom_etd AND prenom_etd = :prenom_etd AND date_de_naissance = :date_de_naissance AND adresse = :adresse AND id_parcour = :id_parcour AND id_niveau = :id_niveau ;");
$req->execute([
        "nom_etd" => $nom,
        "prenom_etd" => $prenom,
        "date_de_naissance" => $date_naissance,
        "adresse"=> $adresse,
        "id_parcour"=> $parcour,
        "id_niveau"=> $niv 
]);
$etd = $req->fetchAll();

if(isset($etd[0])){
        $_SESSION["errformEtd"]["etd_double"] = "y";
        header("location:../../pages/formulaires/form_etudiant.php");
};


if(!isset($_SESSION["errformEtd"]) && !isset($etd[0])){
        $requeteEnv = $connex->prepare("INSERT INTO etudiants(nom_etd,prenom_etd,date_de_naissance,adresse,id_parcour,id_niveau) VALUES(:nom,:prenom,:date_naissance,:adresse,:parcour,:niv)");                               
        $requeteEnv->execute([
                "nom" => $nom,
                "prenom" => $prenom,
                "date_naissance" => $date_naissance,
                "adresse" => $adresse,
                "parcour" => $parcour,
                "niv" => $niv
                ]);
;
$_SESSION["succées_ajout"]["etd"] = "y";
unset($_SESSION["ajout_etd"]);
unset($_SESSION["errformEtd"]);
header("location:../../pages/formulaires/form_etudiant.php");
}else{
header("location:../../pages/formulaires/form_etudiant.php");
};
?>