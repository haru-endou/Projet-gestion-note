<?php 
session_start();
include("../connexion/connexion_bdd.php");
$nomFiliere = preg_replace("/\s+/"," ",$_POST["nom_filiere"]);
$codeFiliere = preg_replace("/\s+/"," ",$_POST["code_filiere"]);
$idFiliere = $_POST["id_filiere"];

$_SESSION["modif_filiere"]["nom_filiere"] = $nomFiliere;
$_SESSION["modif_filiere"]["code_filiere"] = $codeFiliere;

if(preg_match("/[^a-zA-Z0-9\s\']/",$nomFiliere)){
        $_SESSION["errmodifFiliere"]["nom_filiere"] = "y";
};
if(preg_match("/[^a-zA-Z0-9\s\']/",$codeFiliere)){
        $_SESSION["errmodifFiliere"]["code_filiere"] = "y";
};

$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM filieres WHERE (nom_filiere= :nom_filiere OR code_filiere = :code_filiere) AND NOT id_filiere = :id_filiere; ");
$req->execute([
        "nom_filiere"=>$nomFiliere,
		"code_filiere"=>$codeFiliere,
		"id_filiere"=>$idFiliere
]);

$filiere = $req->fetchAll();

if(isset($filiere[0])){
		if($filiere[0]["nom_filiere"] == $nomFiliere){
			$_SESSION["errmodifFiliere"]["nom_filiere_double"] = "y";
		}else if($filiere[0]["code_filiere"] == $codeFiliere){
			$_SESSION["errmodifFiliere"]["code_filiere_double"] = "y";
		};
		header("location:../modifs/modif_filiere.php?id=" . $idFiliere);
};

if(!isset($_SESSION["errmodifFiliere"]) && !isset($filiere[0])){
                $requeteEnv = $connex->prepare("UPDATE filieres SET nom_filiere = :nom_filiere, code_filiere= :code_filiere WHERE id_filiere = :id_filiere ;");                              
                $requeteEnv->execute([
                        "nom_filiere" => $nomFiliere,
                        "code_filiere"=> $codeFiliere,
						"id_filiere"=>$idFiliere
                ]);
                $_SESSION["succées_modif"]["filiere"] = "y";
                unset($_SESSION["errmodifFiliere"]);
                unset($_SESSION["modif_filiere"]);
                header("location:../../pages/formulaires/form_filiere.php");
}else{
        header("location:../modifs/modif_filiere.php?id=" . $idFiliere);
};