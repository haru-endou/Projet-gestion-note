<?php
session_start();
include("../connexion/connexion_bdd.php");
    $idNote = $_GET["id"];
    $connex = $connexion_bdd;
    $req = $connex->prepare("SELECT * FROM notes WHERE id_note = :id_note ;");
    $req->execute([
        "id_note"=> $idNote
    ]);
    $note = $req->fetchAll();
    $n = $note[0];
    $requeteSupp = $connex->prepare("DELETE FROM notes WHERE id_note =:id_note;");
    $requeteSupp->execute(["id_note" => $idNote]);
    $_SESSION["succées_supp"]["note"] = "y";
    header("location:../../pages/formulaires/form_notes.php?id=" . $n["id_etd"]);
