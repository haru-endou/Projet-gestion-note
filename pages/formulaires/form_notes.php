<?php   
    //Initialisation de la session
    session_start();

    //Inclusion de la connexion_bdd
    include("../../php/connexion/connexion_bdd.php");

    //Inclure les fonctions necessaires
    include("../../php/fonctions/afficheError.php");
    include("../../php/fonctions/recupValue.php");
    include("../../php/fonctions/notifSucces.php");

    $connex = $connexion_bdd;
    $idEtd= $_GET["id"];
    $requeteObt4= $connex->prepare("SELECT * FROM etudiants WHERE id_etd = :id_etd ;");
    $requeteObt4->execute([
     "id_etd"=>$idEtd
    ]);

    $etudiant = $requeteObt4->fetchAll();
    $etd = $etudiant[0];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Connecter le fichier css du style de la notification -->
  <link rel="stylesheet" href="../../CSS/notif_succes.css">
    <title>Formulaire des notes</title>
    <!--<script src="https://cdn.tailwindcss.com"></script>-->
    <script src="../../framework/tailwindCSS/tailwind.js"></script>
    <style>
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slideIn {
            animation: slideInRight 0.4s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out forwards;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">

    <!--Barre de Navigation -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-sm fixed w-full top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">NoteScolaire</span>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="./form_etudiant.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="hidden sm:inline">Retour</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
<?php
    notifSuccess("note","Note");
?>
    <!-- Main Content -->
    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Page Title -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Gestion des Notes
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Ajoutez et consultez les notes de vos élèves
                </p>
            </div>

            <!-- Form Card -->
            <div class="max-w-2xl mx-auto mb-12">
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        Ajouter une note pour : <?php  echo $etd["nom_etd"] . " ".$etd["prenom_etd"]?>
                    </h2>

                    <form id="noteForm" class="space-y-6" action="../../php/ajouts/ajout_note.php" method="POST">
                        <?php
                        if(isset($_SESSION["errformNote"]["note_double"])){
                            ?>
                            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Cette note existe déja , veuillez changer !</div>
                            <?php
                        };
                    ?>
                    <input value="<?php echo $idEtd?>" name="id_etd" hidden>
                        
                        <!-- Matière -->
                        <div>
                            <label for="matiere_note" class="block text-sm font-semibold text-gray-700 mb-2">
                                Matière:
                            </label>
                             <select class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                name="matiere_note"
                                required
                            >
                                <?php
$requeteObt1= $connex->prepare("SELECT * FROM matieres WHERE id_parcour = :id_parcour AND id_niveau = :id_niveau;");
$requeteObt1->execute([
    "id_parcour"=>$etd["id_parcour"],
    "id_niveau"=>$etd["id_niveau"]
]);
$matieres = $requeteObt1->fetchAll();
if(isset($matieres[0])){
    if(isset($_SESSION["ajout_note"])){
        foreach($matieres as $m){
            if(recupValue("ajout_note","matiere_note","") == $m["id_matiere"]){
                ?>
                <option value="<?= $m["id_matiere"]?>"><?= $m["nom_matiere"]?></option>
                <?php
            };
        };
        foreach($matieres as $m){
            if(recupValue("ajout_note","matiere_note","") != $m["id_matiere"]){
                ?>
                <option value="<?= $m["id_matiere"]?>"><?= $m["nom_matiere"]?></option>
                <?php
            };
        };
    }else{
        foreach($matieres as $m){
                ?>
                <option value="<?= $m["id_matiere"]?>"><?= $m["nom_matiere"]?></option>
                <?php
        };
    };

}else{
    ?>
	<option value="">Aucune matière  n'a été enregistrée !</option>
	<?php
};
?>
                                </select>
                        </div>

                        <!-- Note -->
                        <div>
                            <label for="valeur_note" class="block text-sm font-semibold text-gray-700 mb-2">
                                Note (sur 20):
                            </label>
                            <input
                                type="number"
                                name="valeur_note"
                                min="0"
                                max="20"
                                step="0.25"
                                value="<?= recupValue("ajout_note","valeur_note","")?>"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                placeholder="Ex: 15.5"
                            >
                        </div>

<!-- Session de la note -->
                        <div>
                            <label for="session_note" class="block text-sm font-semibold text-gray-700 mb-2">
                                Séssion:
                            </label>
                            <select class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                name="session_note"
                                required
                                
                            >
                                <?php 
                                $requeteObt= $connex->prepare("SELECT * FROM les_session;");
                                $requeteObt->execute();
                                $sessions = $requeteObt->fetchAll();
if(isset($sessions[0])){
    if(isset($_SESSION["ajout_note"])){
        foreach($sessions as $s){
        if(recupValue("ajout_note","session_note","") == $s["id_session"]){
             ?>
        <option value="<?php echo $s['id_session']?>"><?php echo $s["nom_session"] ?></option>
            <?php };
        };

        foreach($sessions as $s){
        if(recupValue("ajout_note","session_note","") != $s["id_session"]){
             ?>
        <option value="<?php echo $s['id_session']?>"><?php echo $s["nom_session"] ?></option>
            <?php };
        };

    }else{
        foreach($sessions as $s){
             ?>
        <option value="<?php echo $s['id_session']?>"><?php echo $s["nom_session"] ?></option>
            <?php
        };
    };
    
}else{
?>
	<option value="">Aucune session  n'a été enregistrée !</option>
	<?php
}; 
?>
    </select>
            </div>
                <!-- Submit Button -->
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-500 to-violet-600 text-white py-4 rounded-xl font-semibold hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center space-x-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Ajouter la note</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-8 max-w-5xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Total des notes</p>
                            <p id="totalNotes" class="text-3xl font-bold text-gray-800 mt-1">
                                <?php
                                    $req = $connex->prepare("SELECT COUNT(*) FROM notes WHERE id_etd = :id_etd;");
                                    $req->execute([
                                        "id_etd"=> $idEtd
                                    ]);
                                    $notes = $req->fetchAll();
                                    $note = $notes[0];
                                    echo $note["COUNT(*)"];
                                   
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
                            <p class="text-sm text-gray-600 font-medium">Moyenne générale</p>
                            <p id="averageGrade" class="text-3xl font-bold text-gray-800 mt-1">
                                <?php
                                    $req = $connex->prepare("SELECT SUM(m.coeff_matiere * n.valeur_note) FROM notes AS n INNER JOIN matieres as m ON n.id_matiere = m.id_matiere WHERE n.id_etd = :id_etd;");
                                    $req->execute([
                                        "id_etd"=> $idEtd
                                    ]);
                                    $notes = $req->fetchAll();
                                    $req1 = $connex->prepare("SELECT SUM(coeff_matiere) FROM matieres WHERE id_parcour = :id_parcour AND id_niveau = :id_niveau ;");
                                    $req1->execute([
                                        "id_parcour"=> $etd["id_parcour"],
                                        "id_niveau"=> $etd["id_niveau"]
                                    ]);
                                    $coeff = $req1->fetchAll();
                                    $totalNote = $notes[0];
                                    $totalCoeff = $coeff[0];
                                    $moyenne = $totalNote["SUM(m.coeff_matiere * n.valeur_note)"]/$totalCoeff["SUM(coeff_matiere)"]; 
                                    echo $moyenne;  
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

                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Note maximale</p>
                            <p id="maxGrade" class="text-3xl font-bold text-gray-800 mt-1">
                                <?php
                                    $req = $connex->prepare("SELECT MAX(valeur_note) FROM notes WHERE id_etd = :id_etd;");
                                    $req->execute([
                                        "id_etd"=> $idEtd
                                    ]);
                                    $notes = $req->fetchAll();
                                    $note = $notes[0];
                                    echo $note["MAX(valeur_note)"];
                                   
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
                <div class="p-6 border-b border-gray-100 flex justify-between">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        Liste des notes
                    </h2>
                </div>
<?php
$requeteObt= $connex->prepare("SELECT n.id_note,n.valeur_note,m.nom_matiere,s.nom_session FROM notes as n INNER JOIN matieres as m ON m.id_matiere = n.id_matiere JOIN les_session as s ON s.id_session = n.id_session WHERE n.id_etd = :id_etd;");
$requeteObt->execute(["id_etd"=>$idEtd]);
$notes= $requeteObt->fetchAll();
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

if(isset($notes[0])){?>
         <!-- Table (hidden by default) -->
    <div id="tableContainer" class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-blue-50 to-violet-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    #
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Matière
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Note
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                   Session
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                   Apréciation
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody id="notesTableBody" class="divide-y divide-gray-100">
    <?php
    foreach($notes as $n){
    ?>
  <tr>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $n["id_note"]?></td>
    <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800"><?php echo $n["nom_matiere"]?></span></td>
    <td class="px-6 py-4"><span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text  text-transparent"><?php echo $n["valeur_note"]?>/20</span></td>
    <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $n["nom_session"]?></td>
    <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo apreciation($n["valeur_note"])["class"]?>"><?php echo apreciation($n["valeur_note"])["text"]?></span></td>
    <td class="px-6 py-4">

    <!-- Boutton supprimer     -->
    <a href="../../php/supps/supp_note.php?id=<?php echo $n["id_note"]?>">
    <button
                class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all duration-200 cursor-pointer"
                title="Supprimer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
    </button></a>

<!-- Boutton modifier-->
            <a href="../../php/modifs/modif_note.php?id=<?php echo $n['id_note']?>">
<button
    class="text-blue-600 hover:text-blue-800 hover:bg-blue-50 p-2 rounded-xl transition-all duration-200 cursor-pointer"
    title="Modifier"
>
    <span class="">Modifer</span>
</button> </a>
</td>
    </tr>
        <?php
        };?>
    </tbody>
    </table>
        </div>
    <?php
}else{?>
      <!-- Empty State -->
                <div id="emptyState" class="p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune note enregistrée</h3>
                    <p class="text-gray-500">Commencez par ajouter votre première note</p>
                </div>
    <?php
    
};?>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8 px-4 sm:px-6 lg:px-8 mt-20">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-gray-400">
                &copy; 2025 NoteScolaire. Tous droits réservés.
            </p>
        </div>
    </footer>
    <?php
        unset($_SESSION["errformNote"]);
        unset($_SESSION["ajout_note"]);
    ?>
</body>
</html>
