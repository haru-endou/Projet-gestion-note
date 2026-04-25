<?php 
        session_start();
        include("../connexion/connexion_bdd.php"); 
         //Inclure les fonctions necessaires
        include("../fonctions/afficheError.php");
        include("../fonctions/recupValue.php");
        include("../fonctions/notifSucces.php");

        $idParcour = $_GET["id"];
        $connex = $connexion_bdd;
        $requete = $connex->prepare("SELECT * FROM parcours WHERE id_parcour = :id_parcour;");
        $requete->execute([
            "id_parcour"=>$idParcour
        ]);
        $parcour = $requete->fetchAll();
        $p = $parcour[0];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
                 <a href="../../pages/formulaires/form_parcour.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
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
                        Modification de Parcours
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Modifier votre Parcour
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
                        Modifier ce parcour
                    </h2>

                    <form id="matiereForm" class="space-y-6" action="../valids/valid_parcour.php" method="POST">
    <?php
    if(isset($_SESSION["errmodifParcour"]["nom_parcour_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Un Parcour du même nom est déja enregistré , veuillez changez le nom !</div>
            <?php
        };
        if(isset($_SESSION["errmodifParcour"]["code_parcour_double"])){
            ?>
            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Un Parcour du même code est déja enregistré , veuillez changez le code !</div>
            <?php
        };

?>
                        <!-- Id du parcour -->
                         <input name="id_parcour" hidden value="<?= $idParcour?>">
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
                                value="<?= recupValue("modif_parcour","nom_parcour", $p["nom_parcour"])?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: Informatique Programmation"
                            >
                        </div>
                        <?php afficheError("errmodifParcour","nom_parcour","Le nom ne doit pas contenir de caractère spéciaux!")?>
                        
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
                                value="<?= recupValue("modif_parcour","code_parcour",$p["code_parcour"])?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                    placeholder="Ex: IP"
                            >
                        </div>
                        <?php afficheError("errmodifParcour","code_parcour","Le Code Parcour ne doit pas contenir de caractère spéciaux!")?>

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
                                    if(isset($_SESSION["modif_parcour"])){
                                        foreach($filieres as $f){
                                            if(recupValue("modif_parcour","filiere_parcour",$p["id_filiere"]) == $f["id_filiere"]){
                                                ?>
                                                <option value="<?= $f["id_filiere"]?>"><?= $f["nom_filiere"]?></option>
                                                <?php 
                                            };
                                        };
                                        foreach($filieres as $f){
                                            if(recupValue("modif_parcour","filiere_parcour",$p["id_filiere"]) != $f["id_filiere"]){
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

     

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8 px-4 sm:px-6 lg:px-8 mt-20">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-gray-400">
                &copy; 2025 NoteScolaire. Tous droits réservés.
            </p>
        </div>
    </footer>

<?php
    unset($_SESSION["errmodifParcour"]);
    unset($_SESSION["modif_parcour"]);
?>
</body>

</html>