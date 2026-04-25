<?php 
        //Initialisation de la session
        session_start();

        //Inclusion de la connexion_bdd
        include("../connexion/connexion_bdd.php");

        //Inclure les fonctions necessaires
        include("../fonctions/afficheError.php");
        include("../fonctions/recupValue.php");

        $idMatiere = $_GET["id"];
        $connex = $connexion_bdd;
        $req = $connex->prepare("SELECT * FROM matieres WHERE id_matiere = :id_matiere");
        $req->execute([
            "id_matiere"=> $idMatiere
        ]);
        $matiere = $req->fetchAll();
        $m = $matiere[0];

        ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulaire des Matières</title>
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
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                     </svg>
                 </div>
                 <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">NoteScolaire</span>
             </div>
             
             <div class="flex items-center space-x-4">
                 <a href="../../pages/formulaires/form_matiere.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                     </svg>
                     <span class="hidden sm:inline">Annuler la modification</span>
                 </a>
             </div>
         </div>
     </div>
 </nav>
 
 <!-- Contenu principal -->
    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Titres -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Modification des Matières
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Modifiez vos matières
                </p>
            </div>

            <!-- Formulaire  -->
            <div class="max-w-2xl mx-auto mb-12">
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        Modifier cette matière
                    </h2>

                    <form id="matiereForm" class="space-y-6" action="../valids/valid_mtr.php" method="POST">
        <?php
        if(isset($_SESSION["errmodifMatiere"]["matiere_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Cette matière éxiste déja , veuillez changer !</div>
            <?php
        };
        ?>
                        <!-- id de la matiere -->
                         <input name="id_matiere" hidden value="<?= $idMatiere?>">
                        
                        <!--Nom Matière -->
                        <div>
                            <label for="nom_matiere" class="block text-sm font-semibold text-gray-700 mb-2">
                                Matière: 
                            </label>
                            <input
                                type="text"
                                name="nom_matiere"
                                required
                                maxlength="100"
                                value="<?= recupValue("modif_matiere","nom_matiere",$m["nom_matiere"])?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                placeholder="Ex: Mathématique"
                            >
                        </div>
                        
                        <!-- Coefficient  -->
                        <div>
                            <label for="coeff_matiere" class="block text-sm font-semibold text-gray-700 mb-2">
                                Coefficient
                            </label>
                            <input
                                type="number"
                                min="1"
                                max="10"
                                name="coeff_matiere"
                                required
                                value="<?= recupValue("modif_matiere","coeff_matiere",$m["coeff_matiere"])?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                placeholder="Ex: 3"
                            >
                        </div>
<!-- Parcour Matiere -->
                        <div>
                            <label for="parcour_matiere" class="block text-sm font-semibold text-gray-700 mb-2">
                                Parcour:
                            </label>
                            <select
                                name="parcour_matiere"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                                <?php 
                        $requeteObt6 = $connexion_bdd->prepare("SELECT * FROM parcours;");
                        $requeteObt6->execute();
                        $parcours = $requeteObt6->fetchAll();
                       if(isset($parcours[0])){
                        if(isset($_SESSION["modif_matiere"]) || isset($m["id_parcour"])){
                            foreach($parcours as $p){
                                if(recupValue("modif_matiere","parcour_matiere",$m["id_parcour"]) == $p["id_parcour"]){
                                    ?>
                                    <option value="<?= $p["id_parcour"]?>"><?= $p["nom_parcour"]?></option>
                                    <?php
                                };
                            };
                            foreach($parcours as $p){
                                if(recupValue("modif_matiere","parcour_matiere",$m["id_parcour"]) != $p["id_parcour"]){
                                    ?>
                                    <option value="<?= $p["id_parcour"]?>"><?= $p["nom_parcour"]?></option>
                                    <?php
                                };
                            };

                        }else{
                            foreach($parcours as $p){
                                    ?>
                                    <option value="<?= $p["id_parcour"]?>"><?= $p["nom_parcour"]?></option>
                                    <?php
                                };
                            };
                        }else{
                            ?>
                            <option value="">Aucun parcours n'a été enregistrés</option>
                            <?php
                        };
?>
                                                            </select>
                        </div>

                        <!-- Niveaux Matiere -->
                        <div>
                            <label for="niveau_matiere" class="block text-sm font-semibold text-gray-700 mb-2">
                                Niveau:
                            </label>
                            <select
                                name="niveau_matiere"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                                <?php 
                        $requeteObt6 = $connexion_bdd->prepare("SELECT * FROM niveaux;");
                        $requeteObt6->execute();
                        $niveaux = $requeteObt6->fetchAll();
                       if(isset($niveaux[0])){
                        if(isset($_SESSION["modif_matiere"]) || isset($m["id_niveau"])){
                            foreach($niveaux as $n){
                                if(recupValue("modif_matiere","niveau_matiere",$m["id_niveau"]) == $n["id_niveau"]){
                                    ?>
                                    <option value="<?= $n["id_niveau"]?>"><?= $n["code_niveau"]?></option>
                                    <?php
                                };
                            };
                            foreach($niveaux as $n){
                                if(recupValue("modif_matiere","niveau_matiere", $m["id_niveau"]) != $n["id_niveau"]){
                                    ?>
                                    <option value="<?= $n["id_niveau"]?>"><?= $n["code_niveau"]?></option>
                                    <?php
                                };
                            };

                        }else{
                            foreach($niveaux as $n){
                                    ?>
                                    <option value="<?= $n["id_niveau"]?>"><?= $n["code_niveau"]?></option>
                                    <?php
                                };
                            };
                        }else{
                            ?>
                            <option value="">Aucun niveaux n'a été enregistrés</option>
                            <?php
                        };
?>
                                                            </select>
                        </div>
                        
                       
                        <!-- Boutton de soummission -->
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-500 to-violet-600 text-white py-4 rounded-xl font-semibold hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center space-x-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Enregistrer ces modifications</span>
                        </button>
                    </form>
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
    unset($_SESSION["errformMatiere"]);
    unset($_SESSION["ajout_matiere"]);
?>

</body>

</html>