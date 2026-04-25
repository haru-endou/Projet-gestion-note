<?php 
function afficheError($indice1,$indice2,$msg){
        if(isset($_SESSION[$indice1][$indice2])){
            ?>
            <div class="text-red-800 my-2"><?= $msg?></div>
            <?php
        };
    };