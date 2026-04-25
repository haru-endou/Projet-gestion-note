<?php 
        //Initialisation de la session
        session_start();

        //Inclusion de la connexion_bdd
        include("../../php/connexion/connexion_bdd.php");

        //Inclure les fonctions necessaires
        include("../../php/fonctions/afficheError.php");
        include("../../php/fonctions/recupValue.php");
        include("../../php/fonctions/notifSucces.php");
        ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Connecter le fichier css du style de la notification -->
  <link rel="stylesheet" href="../../CSS/notif_succes.css">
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
                 <a href="../menu_principale.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                     </svg>
                     <span class="hidden sm:inline">Menu</span>
                 </a>
             </div>
         </div>
     </div>
 </nav>
 <?php
    notifSuccess("matiere", "Matière");
 ?>
 <!-- Contenu principal -->
    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Titres -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Gestion des Matières
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Ajoutez et consultez les diffèrents Matières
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
                        Ajouter une Matière
                    </h2>

                    <form id="matiereForm" class="space-y-6" action="../../php/ajouts/ajout_mtr.php" method="POST">
        <?php
        if(isset($_SESSION["errformMatiere"]["matiere_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Cet matière éxiste déja , veuillez changer !</div>
            <?php
        };
        ?>
                        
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
                                value="<?= recupValue("ajout_matiere","nom_matiere","")?>"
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
                                value="<?= recupValue("ajout_matiere","coeff_matiere","")?>"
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
                        if(isset($_SESSION["ajout_matiere"])){
                            foreach($parcours as $p){
                                if(recupValue("ajout_matiere","parcour_matiere","") == $p["id_parcour"]){
                                    ?>
                                    <option value="<?= $p["id_parcour"]?>"><?= $p["nom_parcour"]?></option>
                                    <?php
                                };
                            };
                            foreach($parcours as $p){
                                if(recupValue("ajout_matiere","parcour_matiere","") != $p["id_parcour"]){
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
                        if(isset($_SESSION["ajout_matiere"])){
                            foreach($niveaux as $n){
                                if(recupValue("ajout_matiere","niveau_matiere","") == $n["id_niveau"]){
                                    ?>
                                    <option value="<?= $n["id_niveau"]?>"><?= $n["code_niveau"]?></option>
                                    <?php
                                };
                            };
                            foreach($niveaux as $n){
                                if(recupValue("ajout_matiere","niveau_matiere","") != $n["id_niveau"]){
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
                            <span>Ajouter cette Matière</span>
                        </button>
                    </form>
                </div>
            </div>

     <!-- Tableaux des Matieres -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex justify-between">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        Liste des Matières
                    </h2>
                    <div class="text-xl font-bold text-gray-800 mb-4">
<a href="../vues/vue_matiere.php" class=" hover:text-blue-400 hover:underline transition-all duration-300" >Vue des Matières</a>
</div>
                </div>
<?php
                        $requeteObt = $connexion_bdd->prepare("SELECT m.id_matiere,m.nom_matiere , m.coeff_matiere , p.nom_parcour , n.code_niveau FROM matieres as m INNER JOIN parcours as p ON p.id_parcour = m.id_parcour JOIN niveaux as n ON n.id_niveau = m.id_niveau ORDER BY id_matiere DESC;");
                        $requeteObt->execute();
                        $matieres = $requeteObt->fetchAll();
if(isset($matieres[0])){
?>
                

                <!-- tableau (Caché par defaut ) -->
                <div id="tableContainer" class=" overflow-x-auto">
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
                                    Coefficient
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Parcour
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Niveau
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody id="notesTableBody" class="divide-y divide-gray-100">
                        
                        <?php
                        
                        foreach($matieres as $mtr){
                        ?>
                            <tr>
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $mtr["id_matiere"]?></td>
                            <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                <?php echo $mtr["nom_matiere"]?>
            </span></td>
                            <td class="px-6 py-4">
                            <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text  text-transparent">
                  <?php echo $mtr["coeff_matiere"]?>
            </span></td>
            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $mtr["nom_parcour"]?></td>
            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $mtr["code_niveau"]?></td>
                            <td class="px-6 py-4">


                            <!-- Boutton supprimer-->
<a href="../../php/supps/supp_mtr.php?id=<?php echo $mtr['id_matiere']?>">
            <button
                class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all duration-200 cursor-pointer"
                title="Supprimer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button> </a>
            
            <!-- Boutton modifier-->
        <a href="../../php/modifs/modif_mtr.php?id=<?php echo $mtr['id_matiere']?>">
            <button
                class="text-blue-600 hover:text-blue-800 hover:bg-blue-50 p-2 rounded-xl transition-all duration-200 cursor-pointer"
                title="Modifier"
            >
            	<span class="">Modifer</span>
            </button>
        </a>
                            </td>
                            </tr>
                            <?php }?>
                        </tbody>
                    </table>
                </div>
    <?php 
}else {
    ?>
    <!-- Etat vide -->
                <div id="etatVide" class=" p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune matière enregistrée</h3>
                    <p class="text-gray-500">Commencez par ajouter votre première matière</p>
                </div>
    <?php };?>
    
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