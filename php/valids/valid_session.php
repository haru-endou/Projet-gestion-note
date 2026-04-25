<?php
session_start();
include("../connexion/connexion_bdd.php");

$nomSession = preg_replace("/\s+/"," ",$_POST["nom_session"]);
$dateDebut = $_POST["debut_session"];
$dateFin = $_POST["fin_session"];
$idSession = $_POST["id_session"];

$_SESSION["modif_session"]["nom_session"] = $nomSession;
$_SESSION["modif_session"]["debut_session"] = $dateDebut;
$_SESSION["modif_session"]["fin_session"] = $dateFin;

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM les_session WHERE nom_session = :nom_session AND NOT id_session = :id_session ;");
$req->execute([
        "nom_session"=> $nomSession,
        "id_session"=> $idSession
]);
$laSession = $req->fetchAll();

if(isset($laSession[0])){
        $_SESSION["errmodifSession"]["nom_session_double"] = "y";
        header("location:../modifs/modif_session.php?id=" . $idSession);
}else{
        $requeteEnv = $connex->prepare("UPDATE les_session SET nom_session = :nom_session ,date_debut = :date_debut ,date_fin = :date_fin WHERE id_session = :id_session ;");                               
        $requeteEnv->execute([
                        "nom_session"=> $nomSession,
                        "date_debut"=> $dateDebut,
                        "date_fin"=> $dateFin,
                        "id_session" => $idSession
                ]);
        $_SESSION["succées_modif"]["session"] ="y";
        unset($_SESSION["errmodifSession"]);
        unset($_SESSION["modif_session"]);
        header("location:../../pages/formulaires/form_session.php");

};
?>