<?php
session_start();
include("../connexion/connexion_bdd.php");

$nomMatiere = preg_replace("/\s+/"," ",$_POST["nom_matiere"]);
$coeffMatiere = $_POST["coeff_matiere"];
$idParcour = $_POST["parcour_matiere"];
$idNiveau = $_POST["niveau_matiere"];
$idMatiere = $_POST["id_matiere"];

$_SESSION["modif_matiere"]['nom_matiere'] = $nomMatiere;
$_SESSION["modif_matiere"]["coeff_matiere"] = $coeffMatiere;
$_SESSION["modif_matiere"]["parcour_matiere"] = $idParcour;
$_SESSION["modif_matiere"]["niveau_matiere"] = $idNiveau;

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM matieres WHERE nom_matiere = :nom_matiere AND id_parcour = :id_parcour AND id_niveau = :id_niveau AND NOT id_matiere = :id_matiere;");
$req->execute([
        "nom_matiere"=> $nomMatiere,
        "id_parcour"=> $idParcour,
        "id_niveau"=> $idNiveau,
        "id_matiere"=> $idMatiere
]);
$matiere = $req->fetchAll();

if(isset($matiere[0])){
        $_SESSION["errmodifMatiere"]["matiere_double"] ="y";
        header("location:../modifs/modif_mtr.php?id=" . $idMatiere);
}else{
        $reqIn = $connex->prepare("UPDATE matieres SET nom_matiere = :nom_matiere, coeff_matiere = :coeff_matiere , id_parcour = :id_parcour , id_niveau = :id_niveau WHERE id_matiere = :id_matiere;");
        $reqIn->execute([
                "nom_matiere"=> $nomMatiere,
                "coeff_matiere"=> $coeffMatiere,
                "id_parcour"=> $idParcour,
                "id_niveau"=> $idNiveau,
                "id_matiere"=> $idMatiere
        ]);
        $_SESSION["succées_modif"]["matiere"] = "y";
        unset($_SESSION["errmodifMatiere"]);
        unset($_SESSION["modif_matiere"]);
        header("location:../../pages/formulaires/form_matiere.php");
};

