<?php
session_start();
include("../connexion/connexion_bdd.php");

$matiereNote = $_POST["matiere_note"];
$valeurNote = $_POST["valeur_note"];
$sessionNote = $_POST["session_note"];
$idEtd = $_POST["id_etd"];
$idNote = $_POST["id_note"];

$_SESSION["modif_note"]["matiere_note"] = $matiereNote;
$_SESSION["modif_note"]["valeur_note"] = $valeurNote;
$_SESSION["modif_note"]["session_note"] = $sessionNote;

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM notes WHERE id_etd = :id_etd AND id_matiere = :id_matiere AND id_session = :id_session AND NOT id_note = :id_note;");
$req->execute([
    "id_etd"=> $idEtd,
    "id_matiere"=> $matiereNote,
    "id_session"=> $sessionNote,
    "id_note"=> $idNote
]);
$note = $req->fetchAll();

if(isset($note[0])){
    $_SESSION["errmodifNote"]["note_double"] = "y";
    header("location:../modifs/modif_note.php?id=" . $idNote);
}else{
    $reqin = $connex->prepare("UPDATE notes SET valeur_note = :valeur_note, id_matiere = :id_matiere , id_etd = :id_etd ,id_session = :id_session WHERE id_note = :id_note ;");
    $reqin->execute([
        "valeur_note"=> $valeurNote,
        "id_matiere"=> $matiereNote,
        "id_etd"=> $idEtd,
        "id_session"=> $sessionNote,
        "id_note"=> $idNote
    ]);

    $_SESSION["succées_modif"]["note"] = "y";
    unset($_SESSION["errmodifNote"]);
    unset($_SESSION["modif_note"]);
    header("location:../../pages/formulaires/form_notes.php?id=" . $idEtd);
};
