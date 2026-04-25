<?php 
        //Initialisation de la session
        session_start();

        //Inclusion de la connexion_bdd
        include("../../php/connexion/connexion_bdd.php");

        //Inclure les fonctions necessaires
        include("../../php/fonctions/afficheError.php");
        include("../../php/fonctions/recupValue.php");
        include("../../php/fonctions/notifSucces.php");
        include("../../php/fonctions/afficheDateComplet.php");
        ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../../CSS/notif_succes.css">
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
    notifSuccess("etd","Etudiant");
 ?>

 <!-- Contenu principal -->

    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- Titres -->

            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Gestion des Etudiants
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Ajoutez et consultez les Etudiants de votre Etablissement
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
                        Ajouter un Etudiant
                    </h2>

                    <form id="filiereForm" class="space-y-6" action="../../php/ajouts/ajout_etd.php" method="POST">
<?php
        if(isset($_SESSION["errformEtd"]["etd_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Cet étudiant éxiste déja , veuillez changer !</div>
            <?php
        };
        ?>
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
                                value="<?= recupValue("ajout_etd","nom_etd","")?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                placeholder="Ex: JEAN"
                            >
                        </div>
                        <?php afficheError("errformEtd","nom_etd","Le nom ne doit pas contenir de nombre ou de caractère spéciaux!")?>
                        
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
                                value="<?= recupValue("ajout_etd","prenom_etd","")?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: Olivier"
                            >
                        </div>
                        <?php afficheError("ajout_etd","prenom_etd","Le prenom ne doit pas contenir de nombre ou de caractère spéciaux!")?>
                        
                        <!-- Date de naissance -->

                        <div>
                            <label for="dtns_etd" class="block text-sm font-semibold text-gray-700 mb-2">
                                Date de naissance
                            </label>
                            <input
                                type="date"
                                name="dtns_etd"
                                required
                                value="<?= recupValue("ajout_etd","dtns_etd","")?>"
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
                                value="<?= recupValue("ajout_etd","adresse_etd","")?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: Sotema"
                            >
                        </div>
                        <?php afficheError("errformEtd","adresse_etd","Le adresse ne doit pas contenir de caractère spéciaux!")?>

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
        if(isset($_SESSION["ajout_etd"])){
            foreach($parcours as $p){
                if(recupValue("ajout_etd","parcour_etd","") == $p["id_parcour"]){
                ?>
                <option value="<?php echo $p['id_parcour']?>"><?php echo $p["nom_parcour"]?></option>
                <?php     };
            };
            foreach($parcours as $p){
                if(recupValue("ajout_etd","parcour_etd","") != $p["id_parcour"]){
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
        if(isset($_SESSION["ajout_etd"])){
            foreach($niveaux as $n){
                if(recupValue("ajout_etd","niveau_etd","") == $n["id_niveau"]){
                ?>
                <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
                <?php     };
            };
            foreach($niveaux as $n){
                if(recupValue("ajout_etd","niveau_etd","") != $n["id_niveau"]){
                    ?>
                    <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
                    <?php     };
                    };
        }else{

        foreach($niveaux as $n){
        ?>
        <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
        <?php     
        };};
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
                            <span>Ajouter cet Etudiant</span>
                        </button>
                    </form>
                </div>
            </div>

     <!-- Tableaux des Etudiants -->

            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex justify-between">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        Liste des Etudiants
                    </h2>
                    <div class="text-xl font-bold text-gray-800 ">
<a href="../vues/vue_etudiant.php" class=" hover:text-blue-400 hover:underline transition-all duration-300" >Vue des Etudiants</a>
</div>
                </div>
                        <?php
            $connex = $connexion_bdd;
            $requeteObt = $connex->prepare("SELECT e.id_etd,e.nom_etd,e.prenom_etd,e.date_de_naissance,e.adresse,p.nom_parcour,n.code_niveau FROM etudiants as e JOIN parcours as p on e.id_parcour = p.id_parcour join niveaux as n ON  e.id_niveau = n.id_niveau ORDER BY e.id_etd DESC LIMIT 25;");
            $requeteObt->execute();
            $etudiants = $requeteObt->fetchAll();
if(isset($etudiants[0])){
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
                                    Nom
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Prenom
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Date de naissance
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Adresse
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
                        
                        foreach($etudiants as $etd){
                        ?>
                            <tr>
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $etd["id_etd"]?></td>
                             <td class="px-6 py-4 text-sm text-gray-700 font-medium uppercase"><?php echo $etd["nom_etd"]?></td>
                             <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $etd["prenom_etd"]?></td>
                             <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo afficheDateComplet($etd["date_de_naissance"])?></td>
                             <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $etd["adresse"]?></td>
                             <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $etd["nom_parcour"]?></td>
                             <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $etd["code_niveau"]?></td>
                             <td class="px-6 py-4 grid grid-cols-2">
         <!-- Boutton de suppression-->
          <a href="../../php/supps/supp_etd.php?id=<?php echo $etd['id_etd']?>">
            <button
                class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all duration-200 cursor-pointer"
                title="Supprimer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button></a>

<!-- Boutton modifier-->
            <a href="../../php/modifs/modif_etd.php?id=<?php echo $etd['id_etd']?>">
                <button
                    class="text-blue-600 hover:text-blue-800 hover:bg-blue-50 p-2 rounded-xl transition-all duration-200 cursor-pointer"
                    title="Modifier"
                >
            <span class="">Modifer</span>
                </button>
            </a>

                        <!-- Boutton notes-->
            <a href="./form_notes.php?id=<?php echo $etd['id_etd']?>">
                <?php ?>                          
                <button
                    class="text-green-600 hover:text-green-800 hover:bg-green-50 p-2 rounded-xl transition-all duration-200 cursor-pointer"
                >
                    <span class="">Notes</span>
                </button>
            </a>

            <!-- Boutton bulletin-->
            <a href="../bulletin/bulletin.php?id=<?php echo $etd['id_etd']?>">
                <?php ?>                          
                <button
                    class="text-yellow-600 hover:text-yellow-800 hover:bg-yellow-50 p-2 rounded-xl transition-all duration-200 cursor-pointer"
                >
                    <span class="">Bulletin</span>
                </button>
            </a>

                        </td>
                            </tr>
                            <?php }?>
                </tbody>
            </table>
        </div>
    <?php
}  else{
    ?>
    <!-- Etat vide -->
                <div id="etatVide" class=" p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune Etudiants enregistrée</h3>
                    <p class="text-gray-500">Commencez par ajouter votre premier Etudiants</p>
                </div>

    <?php }?>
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
    unset($_SESSION["ajout_etd"]);
    unset($_SESSION["errformEtd"]);
?>
</body>

</html>