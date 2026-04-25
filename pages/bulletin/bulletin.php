<?php  
    //Initialisation de la session
    session_start();

    //Inclusion de la connexion_bdd
    include("../../php/connexion/connexion_bdd.php");

    //Inclure les fonctions necessaires
    include("../../php/fonctions/afficheError.php");
    include("../../php/fonctions/recupValue.php");
    include("../../php/fonctions/afficheDateComplet.php");

    $idEtd = $_GET["id"];
    $connex = $connexion_bdd;
    $req = $connex->prepare("SELECT * FROM etudiants INNER JOIN parcours ON parcours.id_parcour = etudiants.id_parcour JOIN niveaux ON niveaux.id_niveau = etudiants.id_niveau WHERE id_etd = :id_etd ;");
    $req->execute(["id_etd"=> $idEtd]);
    $etd = $req->fetchAll();
    $etd = $etd[0];

    $req = $connex->prepare("SELECT * FROM les_session");
    $req->execute();
    $sessions = $req->fetchAll();

 ?>
 	<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bulletin</title>
  <script src="../../framework/tailwindCSS/tailwind.js"></script>
  <script src="../../scripts/note.js" defer></script>
</head>

<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
  <!--Barre de Navigation -->
<nav class="bg-white/80 backdrop-blur-lg shadow-sm fixed w-full top-0 z-50 transition-all duration-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <div class="flex items-center space-x-2">
        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">NoteScolaire</span>
      </div>
      <button class="text-gray-800 hover:text-blue-800 transition-colors duration-200 cursor-pointer text-lg p-2 rounded-xl hover:bg-blue-50" id="btnPDF">Exporter PDF</button>
      <div class="flex items-center space-x-4">
        <a href="../formulaires/form_etudiant.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          <span class="hidden sm:inline">Retour</span>
        </a>
      </div>
    </div>
  </div>
</nav>
<!-- Main Content -->
    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
        	<!-- Statistics Cards -->
            <div class="grid md:grid-cols-2 gap-6 mb-8 max-w-5xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Total des notes</p>
                            <p id="totalNotes" class="text-3xl font-bold text-gray-800 mt-1">
<?php 
    $requeteObt1 = $connexion_bdd->prepare("SELECT COUNT(*) FROM notes WHERE id_etd = :id_etd;");
        $requeteObt1->execute(["id_etd"=>$idEtd]);
        $total = $requeteObt1->fetchAll();
        $valtotal = $total[0]["COUNT(*)"];
        echo $valtotal;

 ?>
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

               

                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Note Maximale</p>
                            <p id="maxGrade" class="text-3xl font-bold text-gray-800 mt-1">
<?php 
    $requeteObt3 = $connexion_bdd->prepare("SELECT MAX(valeur_note) FROM notes WHERE id_etd = :id_etd;");
        $requeteObt3->execute(["id_etd"=>$idEtd]);
        $total = $requeteObt3->fetchAll();
        $valtotal = $total[0]["MAX(valeur_note)"];
        echo $valtotal;

 ?>
                            </p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:justify-between">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                        Bulletin de <?php  echo $etd["nom_etd"] . " " .$etd["prenom_etd"]?>
                    </h2>
                    <p class="flex items-center text-md md:text-lg text-gray-500"><?php echo $etd["nom_parcour"] . "/" . $etd["code_niveau"]?></p>
                </div>
<?php
function apreciation($note){
    if ($note >= 18) {
        return [
            "class"=> 'bg-green-100 text-green-800',
            "text"=> 'Excellent'
        ];
    } else if ($note >= 16) {
        return [
            "class"=> 'bg-blue-100 text-blue-800',
            "text"=> 'Trés Bien'
        ];
    } else if ($note >= 14) {
        return [
            "class"=> 'bg-blue-100 text-blue-800',
            "text"=> 'Bien'
        ];
    }  else if ($note >= 12) {
        return [
            "class"=> 'bg-yellow-100 text-yellow-800',
            "text"=> 'Assez Bien'
        ];
    } else if ($note >= 10) {
        return [
            "class"=> 'bg-orange-100 text-orange-800',
            "text"=> 'Passable'
        ];
    } else {
        return [
            "class"=> 'bg-red-100 text-red-800',
            "text"=> 'Insuffisant'
        ];
    } ;
    };

    global $mg;
    $mg = [];

if (isset($sessions[0])){
    foreach($sessions as $s){
        global $totNote;
        global $totCoeff;

?>
	<div class="pt-8 pb-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
<div class="bg-white border border-gray-100 overflow-hidden">
	<div class="p-6 border-b border-gray-100 flex justify-between">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                        <?php echo $s["nom_session"] ; ?>
                    </h2>
                    <p class="flex items-center text-md md:text-lg text-gray-500 "><?php echo "Du " . $s["date_debut"] . " au " . $s["date_fin"] ?></p>
                </div>
         <!-- Table (hidden by default) -->
    <div id="tableContainer" class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-blue-50 to-violet-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Matière
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Coefficient
                                </th>
                                	<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Note
                                </th>
                                	<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                   Mention
                                </th>
                            </tr>
                        </thead>
                        <tbody id="notesTableBody" class="divide-y divide-gray-100">
<?php 
$sqlmatieres = "SELECT * FROM matieres WHERE matieres.id_parcour = :id_parcour AND matieres.id_niveau = :id_niveau;";
$sqltotaux = "SELECT SUM(matieres.coeff_matiere) as total_coeff,SUM((matieres.coeff_matiere * notes.valeur_note)) as total_note ,((SUM((matieres.coeff_matiere * notes.valeur_note)))/(SUM(matieres.coeff_matiere))) as moyenne FROM matieres INNER JOIN notes ON notes.id_matiere = matieres.id_matiere WHERE notes.id_etd = :id_etd AND notes.id_session = :id_session ;";
$sqlnotes = "SELECT * FROM notes WHERE id_etd = :id_etd AND id_session = :id_session ;";
    $req = $connex->prepare($sqlmatieres);
    $req->execute([
    "id_parcour"=> $etd["id_parcour"],
    "id_niveau"=>$etd["id_niveau"]
    ]);
    $matieres = $req->fetchAll();
    $req = $connex->prepare($sqltotaux);
    $req->execute([
    "id_etd"=> $idEtd,
    "id_session"=>$s["id_session"]
    ]);
    $totaux = $req->fetchAll();
    $totaux = $totaux[0];
    $req = $connex->prepare($sqlnotes);
    $req->execute([
    "id_etd"=> $idEtd,
    "id_session"=>$s["id_session"]
    ]);
    $notes = $req->fetchAll();
    foreach($matieres as $m){
        ?>
<tr>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $m["nom_matiere"]?></td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $m["coeff_matiere"]?></td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium">
        <?php
            $nombreNote = 0; 
            foreach($notes as $n){
            if($n["id_matiere"] == $m["id_matiere"]){
                echo $n["valeur_note"];
                $nombreNote++;
            };
            };
            if($nombreNote == 0){
                echo "-";
            };
        ?>
    </td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                <?php $nombreNote = 0; 
                        foreach($notes as $n){
                        if($n["id_matiere"] == $m["id_matiere"]){
                            echo apreciation($n["valeur_note"])["class"];
                            $nombreNote++;
                        };
                        };
                        if($nombreNote == 0){
                            echo "";
                        };
                ?>
                ">
            <?php $nombreNote = 0; 
                        foreach($notes as $n){
                        if($n["id_matiere"] == $m["id_matiere"]){
                            echo apreciation($n["valeur_note"])["text"];
                            $nombreNote++;
                        };
                        };
                        if($nombreNote == 0){
                            echo "-";
                        };
                ?>
        </span>
    </td>
</tr>
    <?php }; ?>

<tr>
    <td class="px-6 py-4 text-lg text-red-700 font-bold">Totaux</td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $totaux["total_coeff"];?></td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $totaux["total_note"];?></td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"> - </td>
</tr>

<tr>
    <td class="px-6 py-4 text-lg text-green-700 font-bold">Moyenne</td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"> - </td>
    <td class="px-6 py-4 text-lg text-blue-700 font-medium"><?php echo $totaux["moyenne"];?></td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo apreciation($totaux["moyenne"])["class"]?>"><?php echo apreciation($totaux["moyenne"])["text"]?></span>
    </td>
</tr>
    </tbody>
</table>
            </div>
        </div>
    </div>
</div>
                    <?php array_push($mg,$totaux["moyenne"]) ;};}else{?>
                
      <!-- Empty State-->
                <div id="emptyState" class="p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune note enregistrée</h3>
                    <p class="text-gray-500">Commencez par ajouter votre première note</p>
                </div>
<?php  };?>
	
	<div class="bg-white rounded-xl shadow-lg p-6 m-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl text-gray-600 font-bold text-green-700">Moyenne Générale</p>
                            <p id="averageGrade" class="text-xl font-bold text-gray-800 mt-1">
<?php 
    $nombreMoyenne = count($mg);
    $totalMoyenne = 0;
    foreach($mg as $m){
        $totalMoyenne += $m;
    };
    echo $totalMoyenne/$nombreMoyenne;
 ?>

</p>
                        </div>
                        <div class="w-12 h-12 bg-violet-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>
    </div>
            </body>

</html>