<?php
session_start();
include("../connexion/connexion_bdd.php");

$matiereNote = $_POST["matiere_note"];
$valeurNote = $_POST["valeur_note"];
$sessionNote = $_POST["session_note"];
$idEtd = $_POST["id_etd"];

$_SESSION["ajout_note"]["matiere_note"] = $matiereNote;
$_SESSION["ajout_note"]["valeur_note"] = $valeurNote;
$_SESSION["ajout_note"]["session_note"] = $sessionNote;

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM notes WHERE id_etd = :id_etd AND id_matiere = :id_matiere AND id_session = :id_session ;");
$req->execute([
    "id_etd"=> $idEtd,
    "id_matiere"=> $matiereNote,
    "id_session"=> $sessionNote
]);
$note = $req->fetchAll();

if(isset($note[0])){
    $_SESSION["errformNote"]["note_double"] = "y";
    header("location:../../pages/formulaires/form_notes.php?id=" . $idEtd);
}else{
    $reqin = $connex->prepare("INSERT INTO notes (valeur_note,id_matiere,id_etd,id_session) VALUES(:valeur_note,:id_matiere,:id_etd,:id_session) ;");
    $reqin->execute([
        "valeur_note"=> $valeurNote,
        "id_matiere"=> $matiereNote,
        "id_etd"=> $idEtd,
        "id_session"=> $sessionNote
    ]);
    $_SESSION["succées_ajout"]["note"] = "y";
    unset($_SESSION["errformNote"]);
    unset($_SESSION["ajout_note"]);
    header("location:../../pages/formulaires/form_notes.php?id=" . $idEtd);
};
