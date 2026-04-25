<!-- code php-->
 <?php
 session_start();
 include("../connexion/connexion_bdd.php");
 //Inclure les fonctions necessaires
        include("../../php/fonctions/afficheError.php");
        include("../../php/fonctions/recupValue.php");

 $idEtd = $_GET["id"];
  $connex = $connexion_bdd;
            $requeteObt = $connex->prepare("SELECT * FROM etudiants WHERE id_etd = :id_etd");
            $requeteObt->execute(["id_etd"=> $idEtd]);
            $etudiants = $requeteObt->fetchAll();
            $etd = $etudiants[0];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulaire des étudiants</title>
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
                 <a href="../../pages/formulaires/form_etudiant.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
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
                        Modifications des Etudiants
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Modifiez les informations sur les Etudiants de votre Etablissement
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
                        Modifier un Etudiant
                    </h2>

                    <form id="filiereForm" class="space-y-6" action="../valids/valid_etd.php" method="POST">
                        <?php
        if(isset($_SESSION["errmodifEtd"]["etd_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Cet étudiant éxiste déja , veuillez changer !</div>
            <?php
        };
        ?>
                        <!-- id -->
                         <input hidden name="id_etd" value="<?= $etd["id_etd"]?>">
                        <!-- Nom -->
                        <div>
                            <label for="nom_etd" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nom
                            </label>
                            <input
                                type="text"
                                name="nom_etd"
                                required
                                maxlength="200"
                                value="<?= recupValue("modif_etd","nom_etd",$etd["nom_etd"])?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                placeholder="Ex: JEAN"
                            >
                        </div>
                        <?php afficheError("errmodifEtd","nom_etd","Le nom ne doit pas contenir de caractère spéciaux!")?>
                        
                        <!-- Prenom -->

                        <div>
                            <label for="prenom_etd" class="block text-sm font-semibold text-gray-700 mb-2">
                                Prènom
                            </label>
                            <input
                                type="text"
                                name="prenom_etd"
                                required
                                maxlength="200"
                                value="<?= recupValue("modif_etd","prenom_etd",$etd["prenom_etd"])?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: Olivier"
                            >
                        </div>
                        <?php afficheError("errmodifEtd","prenom_etd","Le prenom ne doit pas contenir de caractère spéciaux!")?>
                        
                        <!-- Date de naissance -->

                        <div>
                            <label for="dtns_etd" class="block text-sm font-semibold text-gray-700 mb-2">
                                Date de naissance
                            </label>
                            <input
                                type="date"
                                name="dtns_etd"
                                required
                                value="<?= recupValue("modif_etd","dtns_etd",$etd["date_de_naissance"])?>"
                                <?php $today = date('Y-m-d')?>
                                max="<?= $today?>"

                                min="1800-01-01"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                        </div>
                        
                         <!-- Adresse -->
                        <div>
                            <label for="adresse_etd" class="block text-sm font-semibold text-gray-700 mb-2">
                                Adresse
                            </label>
                            <input
                                type="text"
                                name="adresse_etd"
                                required
                                maxlength="200"
                                value="<?= recupValue("modif_etd","adresse_etd",$etd["adresse"])?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: Sotema"
                            >
                        </div>
                        <?php afficheError("errmodifEtd","adresse_etd","Le adresse ne doit pas contenir de caractère spéciaux!")?>

                         <!-- Parcours -->
                        <div>
                            <label for="parcour_etd" class="block text-sm font-semibold text-gray-700 mb-2">
                                Parcours
                            </label>
                            <select
                                name="parcour_etd"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                                <?php 
    
    $requeteObt6 = $connexion_bdd->prepare("SELECT * FROM parcours");
    $requeteObt6->execute();
    $parcours = $requeteObt6->fetchAll();
    if(isset($parcours[0])){
        if(isset($_SESSION["modif_etd"]) || isset($etd["id_parcour"])){
            foreach($parcours as $p){
                if(recupValue("modif_etd","parcour_etd",$etd["id_parcour"]) == $p["id_parcour"]){
                ?>
                <option value="<?php echo $p['id_parcour']?>"><?php echo $p["nom_parcour"]?></option>
                <?php     };
            };
            foreach($parcours as $p){
                if(recupValue("modif_etd","parcour_etd",$etd["id_parcour"]) != $p["id_parcour"]){
                    ?>
                    <option value="<?php echo $p['id_parcour']?>"><?php echo $p["nom_parcour"]?></option>
                    <?php     };
                    };
        }else{

        foreach($parcours as $p){
        ?>
        <option value="<?php echo $p['id_parcour']?>"><?php echo $p["nom_parcour"]?></option>
        <?php     
        };
        };
    }else{
        ?>
        <option value="">Aucune parcours n'a été enregistrée !</option>
        <?php
    }; 
        ?>
                            </select>
                        </div>

                        <!-- Niveau -->

                        <div>
                            <label for="niveau_etd" class="block text-sm font-semibold text-gray-700 mb-2">
                                Niveau
                            </label>
                            <select
                                name="niveau_etd"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                                <?php 
    
    $requeteObt6 = $connexion_bdd->prepare("SELECT * FROM niveaux");
    $requeteObt6->execute();
    $niveaux = $requeteObt6->fetchAll();
    if(isset($niveaux[0])){
        if(isset($_SESSION["modif_etd"]) || isset($etd["id_niveau"])){
            foreach($niveaux as $n){
                if(recupValue("modif_etd","niveau_etd",$etd["id_niveau"]) == $n["id_niveau"]){
                ?>
                <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
                <?php     };
            };
            foreach($niveaux as $n){
                if(recupValue("modif_etd","niveau_etd",$etd["id_niveau"]) != $n["id_niveau"]){
                    ?>
                    <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
                    <?php     };
                    };
        }else{

        foreach($niveaux as $n){
        ?>
        <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
        <?php     
        };
        };
    }else{
        ?>
        <option value="">Aucun niveaux n'a été enregistrée !</option>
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
                            <span>Enregistrer les modifications</span>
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
    unset($_SESSION["modif_etd"]);
    unset($_SESSION["errmodifEtd"]);
?>
</body>

</html>