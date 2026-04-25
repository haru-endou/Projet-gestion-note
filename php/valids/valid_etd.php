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
$idEtd = $_POST["id_etd"];

$_SESSION["modif_etd"]["nom_etd"]= $nom;
$_SESSION["modif_etd"]["prenom_etd"]= $prenom;
$_SESSION["modif_etd"]["dtns_etd"]= $date_naissance;
$_SESSION["modif_etd"]["adresse_etd"]= $adresse;
$_SESSION["modif_etd"]["parcour_etd"]= $parcour;
$_SESSION["modif_etd"]["niveau_etd"]= $niv;

if(preg_match("/[^a-zA-Z\s\']/",$nom)){
        $_SESSION["errmodifEtd"]["nom_etd"]="y";};
if(preg_match("/[^a-zA-Z\s\']/",$prenom)){
        $_SESSION["errmodifEtd"]["prenom_etd"]="y";
};
if(preg_match("/[^a-zA-Z0-9\s\']/",$adresse)){
        $_SESSION["errmodifEtd"]["adresse_etd"]="y";
};

$req = $connex->prepare("SELECT * FROM etudiants WHERE nom_etd= :nom_etd AND prenom_etd = :prenom_etd AND date_de_naissance = :date_de_naissance AND adresse = :adresse AND id_parcour = :id_parcour AND id_niveau = :id_niveau AND NOT id_etd = :id_etd;");
$req->execute([
        "nom_etd" => $nom,
        "prenom_etd" => $prenom,
        "date_de_naissance" => $date_naissance,
        "adresse"=> $adresse,
        "id_parcour"=> $parcour,
        "id_niveau"=> $niv,
        "id_etd"=> $idEtd 
]);
$etd = $req->fetchAll();

if(isset($etd[0])){
        $_SESSION["errformEtd"]["etd_double"] = "y";
        header("location:../modifs/modif_etd.php?id=" . $idEtd);
};

if(!isset($_SESSION["errmodifEtd"]) && !isset($etd[0])){
        $requeteEnv = $connex->prepare("UPDATE etudiants SET nom_etd = :nom_etd ,prenom_etd = :prenom_etd , date_de_naissance = :date_de_naissance ,adresse = :adresse_etd ,id_parcour = :id_parcour,id_niveau = :id_niveau WHERE id_etd = :id_etd;");                               
        $requeteEnv->execute([
                "nom_etd" => $nom,
                "prenom_etd" => $prenom,
                "date_de_naissance" => $date_naissance,
                "adresse_etd" => $adresse,
                "id_parcour" => $parcour,
                "id_niveau" => $niv,
                "id_etd" => $idEtd
                ]);
;
$_SESSION["succées_modif"]["etd"] = "y";
unset($_SESSION["modif_etd"]);
unset($_SESSION["errmodifEtd"]);
header("location:../../pages/formulaires/form_etudiant.php");
}else{
header("location:../modifs/modif_etd.php?id=" . $idEtd);
};
?>