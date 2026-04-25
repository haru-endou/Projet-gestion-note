<?php   
    //Initialisation de la session
    session_start();

    //Inclusion de la connexion_bdd
    include("../connexion/connexion_bdd.php");

    //Inclure les fonctions necessaires
    include("../fonctions/afficheError.php");
    include("../fonctions/recupValue.php");

    $connex = $connexion_bdd;
    $idNote = $_GET["id"];
    $requeteObt4 = $connex->prepare("SELECT * FROM notes INNER JOIN etudiants ON etudiants.id_etd = notes.id_etd  WHERE id_note = :id_note ;");
    $requeteObt4->execute([
     "id_note"=>$idNote
    ]);
    $notes = $requeteObt4->fetchAll();
    $n = $notes[0];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                    <a href="../../pages/formulaires/form_notes.php?id=?<?= $n["id_etd"]?>" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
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
            <!-- Page Title -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Modifications des Notes
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Modifier la note de cet élève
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
                        Modifier la note de : <?php  echo $n["nom_etd"] . " ".$n["prenom_etd"]?>
                    </h2>

                    <form id="noteForm" class="space-y-6" action="../valids/valid_note.php" method="POST">
                        <?php
                        if(isset($_SESSION["errmodifNote"]["note_double"])){
                            ?>
                            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Cette note existe déja , veuillez changer !</div>
                            <?php
                        };
                    ?>
                    <input value="<?php echo $n["id_etd"]?>" name="id_etd" hidden>
                    <input value="<?php echo $n["id_note"]?>" name="id_note" hidden>
                        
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
    "id_parcour"=>$n["id_parcour"],
    "id_niveau"=>$n["id_niveau"]
]);
$matieres = $requeteObt1->fetchAll();
if(isset($matieres[0])){
    if(isset($_SESSION["modif_note"]) || isset($notes[0])){
        foreach($matieres as $m){
            if(recupValue("modif_note","matiere_note",$n["id_matiere"]) == $m["id_matiere"]){
                ?>
                <option value="<?= $m["id_matiere"]?>"><?= $m["nom_matiere"]?></option>
                <?php
            };
        };
        foreach($matieres as $m){
            if(recupValue("modif_note","matiere_note",$n["id_matiere"]) != $m["id_matiere"]){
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
                                value="<?= recupValue("modif_note","valeur_note",$n["valeur_note"])?>"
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
    if(isset($_SESSION["modif_note"]) || isset($notes[0])){
        foreach($sessions as $s){
        if(recupValue("modif_note","session_note",$n["id_session"]) == $s["id_session"]){
             ?>
        <option value="<?php echo $s['id_session']?>"><?php echo $s["nom_session"] ?></option>
            <?php };
        };

        foreach($sessions as $s){
        if(recupValue("modif_note","session_note",$n["id_session"]) != $s["id_session"]){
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
                            <span>Enregistrer les modifications</span>
                        </button>
                    </form>
                </div>
            </div>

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
        unset($_SESSION["errmodifNote"]);
        unset($_SESSION["modif_note"]);
    ?>
</body>
</html>
