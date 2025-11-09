<?php

// $amigo = array('telefono' => 11223123, 'edad', 29);

// extract($amigo); //extrae los indices como si fueran variables
// echo $telefono;


$semana = array('Lunes', 'Martes','Miercoles','Jueves','Viernes','Sabado','Domingo');

// $ultimodia= array_pop($semana); //extrae el ultimo elemento al final de un arreglo, se guarda en una variable
// foreach($semana as $dia){
//     echo $dia . "<br>";
// }
// echo $ultimodia;


// echo join(' - ', $semana); //recibe como segundo parametro un arreglo y va separar va mostrar los elementos separados por un - o lo que sea
// echo count($semana); //contar la cantidad de arreglo

// sort($semana); //ordena alfabeticamente y rsort invierte
// echo join(',', $semana);

$semanareverse = array_reverse($semana); //guarda un arreglo de forma invertido 
echo join(',', $semanareverse);
?>