<?php 
        session_start();
        include("../../php/connexion/connexion_bdd.php"); 
         //Inclure les fonctions necessaires
        include("../../php/fonctions/afficheError.php");
        include("../../php/fonctions/recupValue.php");
        include("../../php/fonctions/notifSucces.php");

        if(isset($_POST["filiere_parcour_filtre"])){
            if($_POST["filiere_parcour_filtre"] != ""){
            $idFiliere = $_POST["filiere_parcour_filtre"];
            };
        };
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../../CSS/notif_succes.css">
<title>Formulaire des parcours</title>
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
    notifSuccess("parcour","Parcour");
 ?>
 <!-- Contenu principal -->
    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Titres -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Gestion des Parcours
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Ajoutez et consultez les diffèrentes Parcours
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
                        Ajouter une Parcour
                    </h2>

                    <form id="parcourForm" class="space-y-6" action="../../php/ajouts/ajout_parcour.php" method="POST">
    <?php
    if(isset($_SESSION["errformParcour"]["nom_parcour_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Un Parcour du même nom est déja enregistré , veuillez changez le nom !</div>
            <?php
        };
        if(isset($_SESSION["errformParcour"]["code_parcour_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Un Parcour du même code est déja enregistré , veuillez changez le code !</div>
            <?php
        };

?>
                        <!-- Nom du parcour -->
                        <div>
                            <label for="nom_parcour" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nom parcour
                            </label>
                            <input
                                type="text"
                                name="nom_parcour"
                                required
                                maxlength="200"
                                value="<?= recupValue("ajout_parcour","nom_parcour","")?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: Informatique Programmation"
                            >
                        </div>
                        <?php afficheError("errformParcour","nom_parcour","Le nom ne doit pas contenir de caractère spéciaux!")?>
                        
                        <!-- Code parcour -->
                        <div>
                            <label for="code_parcour" class="block text-sm font-semibold text-gray-700 mb-2">
                                Code parcour
                            </label>
                            <input
                                type="text"
                                name="code_parcour"
                                required
                                maxlength="8"
                                value="<?= recupValue("ajout_parcour","code_parcour","")?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: IP"
                            >
                        </div>
                        <?php afficheError("errformParcour","code_parcour","Le Code Parcour ne doit pas contenir de caractère spéciaux!")?>

                        <!-- Filiére -->
                        <div>
                            <label for="filiere_parcour" class="block text-sm font-semibold text-gray-700 mb-2">
                                Filière
                            </label>
                            <select
                                name="filiere_parcour"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                            <?php
                                $req = $connexion_bdd->prepare("SELECT * FROM filieres;");
                                $req->execute();
                                $filieres = $req->fetchAll();
                                if(isset($filieres[0])){
                                    if(isset($_SESSION["ajout_parcour"])){
                                        foreach($filieres as $f){
                                            if(recupValue("ajout_parcour","filiere_parcour","") == $f["id_filiere"]){
                                                ?>
                                                <option value="<?= $f["id_filiere"]?>"><?= $f["nom_filiere"]?></option>
                                                <?php 
                                            };
                                        };
                                        foreach($filieres as $f){
                                            if(recupValue("ajout_parcour","filiere_parcour","") != $f["id_filiere"]){
                                                ?>
                                                <option value="<?= $f["id_filiere"]?>"><?= $f["nom_filiere"]?></option>
                                                <?php 
                                            };
                                        };
                                    }else{
                                        foreach($filieres as $f){
                                            ?>
                                            <option value="<?= $f["id_filiere"]?>"><?= $f["nom_filiere"]?></option>
                                            <?php
                                        };
                                    };
                                }else{
                                    ?>
                                    <option value="">Aucune filières n'a été enregistrée</option>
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
                            <span>Ajouter ce Parcour</span>
                        </button>
                    </form>
                </div>
            </div>

     <!-- Tableaux des Session -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        Liste des Parcours
                    </h2>
                    <!-- Filiére filtre -->
                     <form action="form_parcour.php" method ="post" class="flex flex-row justify-between items-center">
                        <div class="my-6">
                            <label for="filiere_parcour_filtre" class="block text-sm font-semibold text-gray-700 mb-2">
                                Filière
                            </label>
                            <select
                                name="filiere_parcour_filtre"
                                class=" px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                            <?php
                                $req = $connexion_bdd->prepare("SELECT * FROM filieres;");
                                $req->execute();
                                $filieres = $req->fetchAll(); 
                                if(isset($filieres[0])){
                                    if(isset($idFiliere)){
                                        foreach($filieres as $f){
                                            if($idFiliere == $f["id_filiere"]){
                                                ?>
                                                <option value="<?= $f["id_filiere"]?>"><?= $f["nom_filiere"]?></option>
                                                <?php 
                                            };
                                        };
                                        foreach($filieres as $f){
                                            if($idFiliere != $f["id_filiere"]){
                                                ?>
                                                <option value="<?= $f["id_filiere"]?>"><?= $f["nom_filiere"]?></option>
                                                <?php 
                                            };
                                        };
                                        ?>
                                        <option value="">Aucun filtre</option>
                                        <?php
                                    }else{
                                        ?>
                                        <option value="">Aucun filtre</option>
                                        <?php
                                        foreach($filieres as $f){
                                            ?>
                                            <option value="<?= $f["id_filiere"]?>"><?= $f["nom_filiere"]?></option>
                                            <?php
                                        };
                                    };
                                }else{
                                    ?>
                                    <option value="">Aucune filières n'a été enregistrée</option>
                                    <?php
                                };

                            ?>
                            </select>
                        </div>
                        <button
                            type="submit"
                            class="p-4 bg-gradient-to-r from-blue-500 to-violet-600 text-white rounded-xl font-semibold hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center space-x-2"
                        >
                            <span>Filtrer</span>
                        </button>
                       </form>
                </div>
<?php
                        global $requeteObt;
                        if(isset($idFiliere)){
                            $requeteObt = $connexion_bdd->prepare("SELECT * FROM parcours INNER JOIN filieres ON parcours.id_filiere = filieres.id_filiere WHERE parcours.id_filiere = :id_filiere ORDER BY parcours.id_parcour LIMIT 25 ;");
                            $requeteObt->execute(["id_filiere"=> $idFiliere]);
                        }else{
                            $requeteObt = $connexion_bdd->prepare("SELECT * FROM parcours INNER JOIN filieres ON parcours.id_filiere = filieres.id_filiere  ORDER BY parcours.id_parcour LIMIT 25 ;");
                            $requeteObt->execute();
                        };
                        $parcours = $requeteObt->fetchAll();
if(isset($parcours[0])){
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
                                    Nom parcour
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Code parcour
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Filiére
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody id="notesTableBody" class="divide-y divide-gray-100">
                        
                        <?php
                        
                        foreach($parcours as $p){
                        ?>
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $p["id_parcour"]?></td>
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $p["nom_parcour"]?></td>
                            <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 uppercase"><?php echo $p["code_parcour"]?></span></td>
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo $p["nom_filiere"]?></td>
                            <td class="px-6 py-4">
                                <!-- Boutton supprimer-->
                                <a href="../../php/supps/supp_parcour.php?id=<?php echo $p['id_parcour']?>">
                                       <button
                                            class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all duration-200 cursor-pointer"
                                            title="Supprimer"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                </a>
            
            <!-- Boutton modifier-->

            <a href="../../php/modifs/modif_parcour.php?id=<?php echo $p['id_parcour']?>">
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
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucun parcour enregistré</h3>
                    <p class="text-gray-500">Commencez par ajouter votre premier parcour</p>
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
    unset($_SESSION["errformParcour"]);
    unset($_SESSION["ajout_parcour"]);
?>
</body>

</html>