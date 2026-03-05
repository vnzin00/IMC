<?php

function IMC($peso = 0, $altura = 0){
if($altura == 0){
    return "erro,divisão por zero.";
}
return $peso / ($altura * $altura);
}

?>