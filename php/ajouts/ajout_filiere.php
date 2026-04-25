<?php
session_start();

include("../connexion/connexion_bdd.php");

$nomFiliere = preg_replace("/\s+/"," ",$_POST["nom_filiere"]);
$codeFiliere = preg_replace("/\s+/"," ",$_POST["code_filiere"]);

$_SESSION["ajout_filiere"]["nom_filiere"] = $nomFiliere;
$_SESSION["ajout_filiere"]["code_filiere"] = $codeFiliere;

if(preg_match("/[^a-zA-Z0-9\s\']/",$nomFiliere)){
        $_SESSION["errformFiliere"]["nom_filiere"] = "y";
};
if(preg_match("/[^a-zA-Z0-9\s\']/",$codeFiliere)){
        $_SESSION["errformFiliere"]["code_filiere"] = "y";
};


$connex = $connexion_bdd;
$req = $connex->prepare("SELECT * FROM filieres WHERE nom_filiere= :nom_filiere OR code_filiere = :code_filiere");
$req->execute([
        "nom_filiere"=>$nomFiliere,
        "code_filiere"=>$codeFiliere
]);

$filiere = $req->fetchAll();

if(isset($filiere[0])){
        if($filiere[0]["nom_filiere"] == $nomFiliere){
                $_SESSION["errformFiliere"]["nom_filiere_double"] = "y";
        }else if($filiere[0]["code_filiere"] == $codeFiliere){
                $_SESSION["errformFiliere"]["code_filiere_double"] = "y";
        };
        header("location:../../pages/formulaires/form_filiere.php");
};


if(!isset($_SESSION["errformFiliere"]) && !isset($filiere[0])){
                $requeteEnv = $connex->prepare("INSERT INTO filieres(nom_filiere,code_filiere) VALUES (:nom_filiere, :code_filiere);");                               
                $requeteEnv->execute([
                        "nom_filiere" => $nomFiliere,
                        "code_filiere"=> $codeFiliere
                ]);
                $_SESSION["succées_ajout"]["filiere"] = "y";
                unset($_SESSION["errformFiliere"]);
                unset($_SESSION["ajout_filiere"]);
                header("location:../../pages/formulaires/form_filiere.php");
}else{
        header("location:../../pages/formulaires/form_filiere.php");
};
	?>