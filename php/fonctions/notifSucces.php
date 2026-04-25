<?php 
function notifSuccess($indice,$msg){
        if(isset($_SESSION["succées_ajout"][$indice])){
            ?>
            <div class="text-blue-600 rounded-lg p-4 shadow-lg font-bold text-lg" id="notif_success"><?=$msg?> ajouté(e) avec succées.</div>
            <?php
            unset($_SESSION["succées_ajout"][$indice]);
        }else if(isset($_SESSION["succées_modif"][$indice])){
            ?>
            <div class="text-blue-600 rounded-lg p-4 shadow-lg font-bold text-lg" id="notif_success"><?=$msg?> modifié(e) avec succées.</div>
            <?php
            unset($_SESSION["succées_modif"][$indice]);
        }else if(isset($_SESSION["succées_supp"][$indice])){
            ?>
            <div class="text-blue-600 rounded-lg p-4 shadow-lg font-bold text-lg" id="notif_success"><?=$msg?> supprimé(e) avec succées.</div>
            <?php
            unset($_SESSION["succées_supp"][$indice]);
        };
    };