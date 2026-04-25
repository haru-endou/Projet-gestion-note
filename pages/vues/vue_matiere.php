<?php
    //Initialisation de la session
    session_start();

    //Inclusion de la connexion_bdd
    include("../../php/connexion/connexion_bdd.php");

    //Inclure les fonctions necessaires
    include("../../php/fonctions/afficheError.php");
    include("../../php/fonctions/recupValue.php");
    include("../../php/fonctions/afficheDateComplet.php");
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des Matières</title>
  <script src="../../framework/tailwindCSS/tailwind.js"></script>
  
  <script src="../../scripts/note.js" defer></script>
  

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
      <button class="text-gray-800 hover:text-blue-800 transition-colors duration-200 text-lg p-2 rounded-xl hover:bg-blue-50 cursor-pointer" id="btnPDF">Exporter PDF</button>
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
<div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8" id="zonePDF">
        <div class="max-w-7xl mx-auto">
<!-- Statistics Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-8 max-w-5xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Total des matières</p>
                            <p id="totalNotes" class="text-3xl font-bold text-gray-800 mt-1">
<?php 
$connex= $connexion_bdd;
$requeteObt1 = $connexion_bdd->prepare("SELECT COUNT(*) FROM matieres;");
                        $requeteObt1->execute();
                        $total = $requeteObt1->fetchAll();
                        $valtotal = $total[0]["COUNT(*)"];
                        echo $valtotal;

 ?>

</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Coefficient Moyenne</p>
                            <p id="averageGrade" class="text-3xl font-bold text-gray-800 mt-1">
<?php 
$requeteObt2 = $connexion_bdd->prepare("SELECT AVG(coeff_matiere) FROM matieres;");
                        $requeteObt2->execute();
                        $total = $requeteObt2->fetchAll();
                        $valtotal = $total[0]["AVG(coeff_matiere)"];
                        echo $valtotal;

 ?>

</p>
                        </div>
                        <div class="w-12 h-12 bg-violet-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Coefficient Maximal</p>
                            <p id="maxGrade" class="text-3xl font-bold text-gray-800 mt-1">
<?php 
$requeteObt3 = $connexion_bdd->prepare("SELECT MAX(coeff_matiere) FROM matieres;");
                        $requeteObt3->execute();
                        $total = $requeteObt3->fetchAll();
                        $valtotal = $total[0]["MAX(coeff_matiere)"];
                        echo $valtotal;

 ?>

</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                    </div>
                </div>
            
            </div>
            
            <div class="p-6 shadow-lg m-8 md:m-12 bg-white rounded-xl">
<div><h1 class="text-2xl font-bold text-gray-800 mb-4 text-center">
                    <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">
                        Ordre & Filtre
                    </span>
                </h1></div>
                
                
<form class="space-y-6 " action="vue_matiere.php" method="POST">
	<!-- Ordre -->
    <div>
        <label for="ordre" class="block text-sm font-semibold text-gray-700 mb-2">
            Ordre par : 
        </label>
        <select
            name="ordre"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
        >
        <?php
            $choixOrdre = [["nom"=>"Du plus récent au moins récent","val"=>" id_matiere DESC ;"],["nom"=>"Du moins récent au plus récent","val"=>" id_matiere ASC ;"],["nom"=>"Ordre alphabetique des noms","val"=>" nom_matiere ASC ;"]];
            if(isset($_POST["ordre"])){
                foreach($choixOrdre as $c){
                    if($_POST["ordre"] == $c["val"]){
                        ?>
                        <option value="<?= $c["val"]?>"><?= $c["nom"]?></option>
                        <?php
                    };
                };
                foreach($choixOrdre as $c){
                    if($_POST["ordre"] != $c["val"]){
                        ?>
                        <option value="<?= $c["val"]?>"><?= $c["nom"]?></option>
                        <?php
                    };
                };
                
            }else{
                foreach($choixOrdre as $c){
                        ?>
                        <option value="<?= $c["val"]?>"><?= $c["nom"]?></option>
                        <?php
                };
            };
        ?>
        </select>
        </div>
                        
<div>
    <label for="parcour_matiere_filtre" class="block text-sm font-semibold text-gray-700 mb-2">
        Parcours
    </label>
    <select
        name="parcour_matiere_filtre"
        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
    >
        <?php 
            $requeteObt6 = $connexion_bdd->prepare("SELECT * FROM parcours");
            $requeteObt6->execute();
            $parcours = $requeteObt6->fetchAll();
            if(isset($parcours[0])){
                if(isset($_POST["parcour_matiere_filtre"]) && $_POST["parcour_matiere_filtre"] != ""){
                    foreach($parcours as $p){
                        if($p["id_parcour"] == $_POST["parcour_matiere_filtre"]){
                    ?>
                        <option value="<?php echo $p['id_parcour']?>"><?php echo $p["nom_parcour"]?></option>
                    <?php     
                        };
                    };
                    foreach($parcours as $p){
                        if($p["id_parcour"] != $_POST["parcour_matiere_filtre"]){
                    ?>
                        <option value="<?php echo $p['id_parcour']?>"><?php echo $p["nom_parcour"]?></option>
                    <?php     
                        };
                    };
                    ?>
                    <option value="">Tous les parcours</option>
                    <?php
                }else{
                    ?>
                    <option value="">Tous les parcours</option>
                    <?php
                    foreach($parcours as $p){
                    ?>
                        <option value="<?php echo $p['id_parcour']?>"><?php echo $p["nom_parcour"]?></option>
                    <?php     
                        };
                    };
            }else{
                ?>
                    <option value="">Aucun parcour  n'a été enregistré !</option>
                <?php
            }; 
                ?>
    </select>
        </div>
        <!-- Niveau -->
        <div>
            <label for="niveau_matiere_filtre" class="block text-sm font-semibold text-gray-700 mb-2">
                Niveau
            </label>
            <select
                name="niveau_matiere_filtre"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
            >
            <?php 
                $requeteObt6 = $connexion_bdd->prepare("SELECT * FROM niveaux");
                $requeteObt6->execute();
                $niveaux = $requeteObt6->fetchAll();
                if(isset($niveaux[0])){
                    if(isset($_POST["niveau_matiere_filtre"]) && $_POST["niveau_matiere_filtre"] != ""){
                        foreach($niveaux as $n){
                            if($n["id_niveau"] == $_POST["niveau_matiere_filtre"]){
                        ?>
                            <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
                        <?php     
                            };
                        };
                        foreach($niveaux as $n){
                            if($n["id_niveau"] != $_POST["niveau_matiere_filtre"]){
                        ?>
                            <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
                        <?php     
                            };
                        };
                        ?>
                        <option value="">Tous les niveaux</option>
                        <?php
                    }else{
                        ?>
                        <option value="">Tous les niveaux</option>
                        <?php
                        foreach($niveaux as $n){
                        ?>
                            <option value="<?php echo $n['id_niveau']?>"><?php echo $n["code_niveau"]?></option>
                        <?php     
                            };
                        };
                }else{
                    ?>
                        <option value="">Aucun niveau n'a été enregistré !</option>
                    <?php
                }; 
            ?>
                            </select>
                        </div>
        <div>
<label for="q" class="block text-sm font-semibold text-gray-700 mb-2">
    Recherche
</label>
<input
    type="text"
    name="q"
    value="<?php if(isset($_POST["q"])){
                    $motCle = $_POST["q"];
                    echo $motCle;
                 };?>"
    placeholder="Rechercher un une matiere"
    class="w-full flex flex-1 px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 outline-none"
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
        <span>Filtrer & Ordonner & Rechercher</span>
    </button>

</form>

</div>
<!-- Tableaux des Matieres -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden ">
                <div class="p-6 border-b border-gray-100 flex justify-between">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        Liste des Matières
                    </h2>
                    <div class="text-xl font-bold text-gray-800 ">
<a href="../formulaires/form_matiere.php" class=" hover:text-blue-400 hover:underline transition-all duration-300" >Formulaire des Matières</a>
</div>
        </div>
              <!--  </div> -->
<?php
    $sqlOrdre =" ORDER BY id_matiere DESC ;";
    if(isset($_POST["ordre"])){
        $sqlOrdre = " ORDER BY " . $_POST["ordre"];
    };
    $sqlParcour = "";
    if(isset($_POST["parcour_matiere_filtre"]) && $_POST["parcour_matiere_filtre"] != ""){
        $sqlParcour = " m.id_parcour = " . $_POST["parcour_matiere_filtre"] . " "; 
    };
    $sqlNiveau = "";
    if(isset($_POST["niveau_matiere_filtre"]) && $_POST["niveau_matiere_filtre"] != ""){
        $sqlNiveau =  " m.id_niveau = " . $_POST["niveau_matiere_filtre"] . " "; 
    };
    $sqlQ = "";
    if(isset($_POST["q"]) && $_POST["q"] != ""){
        $e = $_POST["q"];
        $sqlQ = " (m.nom_matiere LIKE " . "'". $e . "%'" . " OR m.nom_matiere LIKE ". "'%". $e . "%'" . " OR m.nom_matiere LIKE ". "'%". $e . "' ) " ;
    };

    $baseSql = "SELECT m.id_matiere,m.nom_matiere,m.coeff_matiere,p.nom_parcour,n.code_niveau FROM matieres as m JOIN parcours as p on m.id_parcour = p.id_parcour join niveaux as n ON  m.id_niveau = n.id_niveau ";

    $finalSql = $baseSql;

    $tabSql = [$sqlParcour, $sqlNiveau, $sqlQ];

    function filtreTab($tab){
        $table = [];
        for($i = 0 ; $i < count($tab) ; $i++){
            if($tab[$i] != ""){
                $table[] = $tab[$i];
            };
        };
        return $table;
    };

    $tabSql1 = filtreTab($tabSql);

    if(isset($tabSql1[0])){
        $finalSql = $finalSql . " WHERE ";
        for($i = 0 ; $i<count($tabSql1) ; $i++){
            if(isset($tabSql1[$i+1])){
                $finalSql = $finalSql . $tabSql1[$i] . " AND ";
            }else if(isset($tabSql1[$i])){
                $finalSql = $finalSql . $tabSql1[$i];
            };
        };
    };

$finalSql = $finalSql . $sqlOrdre;
$requeteObt = $connexion_bdd->prepare($finalSql);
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
                            <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800"><?php echo $mtr["nom_matiere"]?></span></td>
                            <td class="px-6 py-4"><span class="text-2xl font-bold text-violet-600"><?php echo $mtr["coeff_matiere"]?></span></td>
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
    </button> </a>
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

</body>

</html>