<?php
function recupDate($date,$debut,$fin){
    $chaine = "";
    for($i = $debut ; $i<= $fin ; $i++){
        $chaine = $chaine . $date[$i];
    };
    return $chaine;
};

function moisComplet($indexMois){
    $mois = ["Janvier","Février","Mars","Avril","Mai","Juin","Juillet","Août","Septembre","Octobre","Novembre","Décembre"];
    return $mois[intval($indexMois) -1];
}

function afficheDateComplet($date){
    $annee = recupDate($date,0,3);
    $mois = recupDate($date,5,6);
    $jour = recupDate($date,8,9);
    $mois = moisComplet($mois);
    return $jour ." " . $mois . " ". $annee;
};
