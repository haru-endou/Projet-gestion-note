<?php
session_start();
include("../connexion/connexion_bdd.php");

$nomSession = preg_replace("/\s+/"," ",$_POST["nom_session"]);
$dateDebut = $_POST["debut_session"];
$dateFin = $_POST["fin_session"];

$_SESSION["ajout_session"]["nom_session"] = $nomSession;
$_SESSION["ajout_session"]["debut_session"] = $dateDebut;
$_SESSION["ajout_session"]["fin_session"] = $dateFin;

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM les_session WHERE nom_session = :nom_session ;");
$req->execute([
        "nom_session"=> $nomSession
]);
$laSession = $req->fetchAll();

if(isset($laSession[0])){
        $_SESSION["errformSession"]["nom_session_double"] = "y";
        header("location:../../pages/formulaires/form_session.php");
}else{
        $requeteEnv = $connex->prepare("INSERT INTO les_session(nom_session,date_debut,date_fin) VALUES(:nom_session,:date_debut,:date_fin);");                               
        $requeteEnv->execute([
                        "nom_session"=> $nomSession,
                        "date_debut"=> $dateDebut,
                        "date_fin"=> $dateFin
                ]);
        $_SESSION["succées_ajout"]["session"] ="y";
        unset($_SESSION["errformSession"]);
        unset($_SESSION["ajout_session"]);
        header("location:../../pages/formulaires/form_session.php");

};
?>