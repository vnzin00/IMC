<?php
//comando para inserir outro codigo php que esta em outro arquivo
include_once "./funcoes.php";

// criar váriaveis para receber os dados do formulário
$peso = filter_input(INPUT_POST,"peso",FILTER_VALIDATE_FLOAT);
$altura = filter_input(INPUT_POST,"altura",FILTER_VALIDATE_FLOAT);
$nome = filter_input(INPUT_POST,"nome",FILTER_SANITIZE_SPECIAL_CHARS);
$erro = false;
$resultado = 0;
//IMPRIMIR AS VARIAVEIS com seus tipos
//echo var_dump($peso), "<BR>";
//echo var_dump($altura), "<BR>";
//echo var_dump($operacao), "<BR>";

if(!$peso & gettype($peso) == "boolean"){
    echo "<div style='color:red'>", "Peso está errado", "</div>";
    $erro = true;
}
if(!$altura & gettype($altura) == "boolean"){
    echo "<div style='color:red'>", "Altura está errada", "</div>";
     $erro = true;
}

if(!$erro){
    //calcular o imc
    $resultado = IMC($peso , $altura);
     echo "<div>", "O resultado do IMC de $nome", " é igual a ", number_format($resultado),"</div>";
}

