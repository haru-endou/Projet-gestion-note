<?php
     //Initialisation de la session
        session_start();

        //Inclusion de la connexion_bdd
        include("../connexion/connexion_bdd.php");

        //Inclure les fonctions necessaires
        include("../fonctions/afficheError.php");
        include("../fonctions/recupValue.php");

        $idSession = $_GET["id"];
        $connex = $connexion_bdd;
        $req = $connex->prepare("SELECT * FROM les_session WHERE id_session = :id_session;");
        $req->execute([
            "id_session"=> $idSession
        ]);
        $laSession = $req->fetchAll();
        $s = $laSession[0];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulaire des Sessions</title>
    <!--<script src="https://cdn.tailwindcss.com"></script>-->
    <script src="../../framework/tailwindCSS/tailwind.js"></script>
    <script src="../../scripts/session.js" defer async></script>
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
                 <a href="../../pages/formulaires/form_session.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                     </svg>
                     <span class="hidden sm:inline">Annuler les modifications</span>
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
                        Modification des Sessions
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Modifier vos sessions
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
                        Modifier cette Session
                    </h2>

                    <form id="sessionForm" class="space-y-6" action="../valids/valid_session.php" method="POST">
                     <?php
                        if(isset($_SESSION["errmodifSession"]["nom_session_double"])){
                            ?>
                            <div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">Une session du même nom existe déja , veuillez changer !</div>
                            <?php
                        };
                    ?>
                        <!-- Id de la session -->
                         <input name="id_session" hidden value="<?= $idSession?>">
                        <!-- Nom Session-->
                        <div>
                            <label for="nom_session" class="block text-sm font-semibold text-gray-700 mb-2">
                                Séssion:
                            </label>
                            <input
                                type="text"
                                name="nom_session"
                                maxlength="50"
                                value="<?= recupValue("modif_session","nom_session",$s["nom_session"])?>"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                                placeholder="Ex: Examen 1er Semestre"
                            >
                        </div>
                        
                        <!-- Date de debut session  -->
                        <div>
                            <label for="debut_session" class="block text-sm font-semibold text-gray-700 mb-2">
                                Debut de la Séssion :
                            </label>
                            <input
                                type="date"
                                id="debut_session"
                                name="debut_session"
                                value="<?= recupValue("modif_session","debut_session",$s["date_debut"])?>"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                        </div>

                        <!-- Date de fin de session  -->
                        <div>
                            <label for="debut_session" class="block text-sm font-semibold text-gray-700 mb-2">
                                Fin de la Séssion :
                            </label>
                            <input
                                type="date"
                                name="fin_session"
                                id="fin_session"
                                value="<?= recupValue("modif_session","fin_session", $s["date_fin"])?>"
                                required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                        </div>

                       
                        <!-- Boutton de soummission -->
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-500 to-violet-600 text-white py-4 rounded-xl font-semibold hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center space-x-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Enregistrer les modifications </span>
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
    unset($_SESSION["errmodifSession"]);
    unset($_SESSION["modif_session"]);
?>
</body>
</html>