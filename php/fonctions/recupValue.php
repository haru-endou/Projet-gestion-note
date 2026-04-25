<?php
function recupValue($indice1,$indice2,$val){
        if(isset($_SESSION[$indice1][$indice2])){
            return $_SESSION[$indice1][$indice2];
        }else{
            if($val != ""){
                return $val;
            }else{
                 return '';
            };
        };
    };