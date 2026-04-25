<?php
session_start();
include("../connexion/connexion_bdd.php");

$nomMatiere = preg_replace("/\s+/"," ",$_POST["nom_matiere"]);
$coeffMatiere = $_POST["coeff_matiere"];
$idParcour = $_POST["parcour_matiere"];
$idNiveau = $_POST["niveau_matiere"];

$_SESSION["ajout_matiere"]['nom_matiere'] = $nomMatiere;
$_SESSION["ajout_matiere"]["coeff_matiere"] = $coeffMatiere;
$_SESSION["ajout_matiere"]["parcour_matiere"] = $idParcour;
$_SESSION["ajout_matiere"]["niveau_matiere"] = $idNiveau;

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM matieres WHERE nom_matiere = :nom_matiere AND id_parcour = :id_parcour AND id_niveau = :id_niveau ;");
$req->execute([
        "nom_matiere"=> $nomMatiere,
        "id_parcour"=> $idParcour,
        "id_niveau"=> $idNiveau
]);
$matiere = $req->fetchAll();

if(isset($matiere[0])){
        $_SESSION["errformMatiere"]["matiere_double"] ="y";
        header("location:../../pages/formulaires/form_matiere.php");
}else{
        $reqIn = $connex->prepare("INSERT INTO matieres (nom_matiere,coeff_matiere,id_parcour,id_niveau) VALUES (:nom_matiere,:coeff_matiere,:id_parcour,:id_niveau);");
        $reqIn->execute([
                "nom_matiere"=> $nomMatiere,
                "coeff_matiere"=> $coeffMatiere,
                "id_parcour"=> $idParcour,
                "id_niveau"=> $idNiveau
        ]);
        $_SESSION["succées_ajout"]["matiere"] = "y";
        unset($_SESSION["errformMatiere"]);
        unset($_SESSION["ajout_matiere"]);
        header("location:../../pages/formulaires/form_matiere.php");
};

