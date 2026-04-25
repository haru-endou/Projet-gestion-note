<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menu Principal</title>
     <script src="../framework/tailwindCSS/tailwind.js"></script>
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
        #contientLienForm:hover #liens {
          display: inline;
        }
        #contientLienVue:hover #vue{
          display: inline;
        }
    </style>
</head>
</head>
  <body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen pt-40">
    <!--Barre de Navigation -->
<nav class="bg-white/80 backdrop-blur-lg shadow-sm fixed w-full top-0 z-50 transition-all duration-300 text-xl">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class=" items-center p-2 md:p-3 md:flex md:justify-between">
      <div class="flex items-center space-x-2">
        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">NoteScolaire</span>
      </div>
      
      <div class="flex items-center space-x-4 text-lg mt-4 md:mt-0">
        <div id="contientLienForm" class="text-gray-700 flex items-center space-x-2 cursor-pointer relative">
          Formulaires
          <div class="hidden absolute -left-2 top-10 md:top-7 space-x-2 bg-white rounded-lg " id="liens">
            <a href="formulaires/form_etudiant.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Etudiants</a>
            <a href="formulaires/form_matiere.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Matières</a>
            <a href="formulaires/form_session.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Séssions</a>
            <a href="formulaires/form_filiere.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Filières</a>
            <a href="formulaires/form_parcour.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Parcours</a>
            <a href="formulaires/form_niveau.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Niveaux</a>
          </div>
        </div>
        <div id="contientLienVue" class="text-gray-700 flex items-center space-x-2  cursor-pointer relative">
  Vues
  <div class="hidden absolute -left-2 top-10 md:top-7 space-x-2 bg-white rounded-lg" id="vue">
    <a href="vues/vue_etudiant.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Etudiants</a>
    <a href="vues/vue_matiere.php" class="hover:text-blue-600 transition-colors duration-200 p-3 my-3 md:my-0">Matières</a>
  </div>
</div>
        <a href="authentification/authentification.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
          Déconnexion
        </a>
        <a href="a_propos.php" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 flex items-center space-x-2">
          A propos
        </a>
      </div>
    </div>
  </div>
</nav>
    <div class="px-4 md:px-auto">
         <!-- Titres -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Bienvenue dans notre site NoteScolaire
                    </span>
                </h1>
                <p class="text-lg text-gray-600">
                    Gérer les notes de vos étudiants avec notre site Web ainsi que ses différentes fonctionnalités.
                    NoteScolaire est le meilleur choix pour tout Université voulat gérer les notes de ces étudiants efficacement et de manière professionnelle.
                </p>
            </div>
            
</div>
  </body>
</html>
