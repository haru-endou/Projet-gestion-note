<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Authentification</title>
  <script src="../../framework/tailwindCSS/tailwind.js"></script>
</head>
<body class="bg-gradient-to-r from-blue-600 to-violet-600 min-h-screen pt-20">
  <!--Barre de Navigation -->
<nav class="bg-white/80 backdrop-blur-lg shadow-sm fixed w-full top-0 z-50 transition-all duration-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-center items-center h-16">
      <div class="flex items-center space-x-2">
        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">NoteScolaire</span>
      </div>
      
    </div>
  </div>
</nav>


 <div class="text-center mb-12">
   <h1 class="text-4xl md:text-5xl font-bold mb-4">
     <span class="text-white">
       Authentification
     </span>
   </h1>
 </div>
 
  <!-- Formulaire  -->
            <div class="max-w-2xl  mx-6 md:mx-auto mb-12">
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">

                    <form id="authForm" class="space-y-6" action="../../php/verif/verif_auth.php" method="POST">
                    <?php
                    session_start();
                    $fl;

if(isset($_SESSION["err"]["nomU"]) && isset($_SESSION["err"]["mdp"])){
	?>
		<div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">  ! ERREUR , Le nom de l'utilisateur ainsi que le mot de passe sont incorrectes </div>
		<?php
}else if(isset($_SESSION["err"]["nomU"]) && !isset($_SESSION["err"]["mdp"])){
?>
	<div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">  ! ERREUR , Le nom de l'utilisateur est incorrecte </div>
	<?php
}else if(!isset($_SESSION["err"]["nomU"]) && isset($_SESSION["err"]["mdp"])){
?>
	<div class="text-red-800 bg-red-50 border border-2 border-red-300 p-6 m-4 rounded-xl">  ! ERREUR , Le mot de passe est incorrecte </div>
	<?php
	};

  function recupValue($indice){
    if(isset($_SESSION["auth"][$indice])){
      return $_SESSION["auth"][$indice];
    }else{
      return "";
    }
  };
?>
                        <div>
                            <label for="nomUser" class="block text-sm font-semibold text-gray-700 mb-2 ">
                              Nom utilisateur
                            </label>
                            <input
                                type="text"
                                name="nomUser"
                                required
                                maxlength="300"
                                value="<?= recupValue("nomUser")?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                        </div>
                        
                        
                        <!-- Mot de passe -->
                        <div>
                            <label for="mdp" class="block text-sm font-semibold text-gray-700 mb-2">
                                Mot de passe
                            </label>
                            <input
                                type="password"
                                name="mdp"
                                required
                                minlength="6"
                                maxlength="12"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
                            >
                        </div>
                        

                       
                        <!-- Boutton de soummission -->
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-500 to-violet-600 text-white py-4 rounded-xl font-semibold hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center space-x-2"
                        >
                            <span>Se connecter</span>
                        </button>
                    </form>
                    </div>
                    </div>
 
 <?php
    unset($_SESSION["err"]);
    unset($_SESSION["auth"]);
 ?>
</body>

</html>