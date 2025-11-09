<?php

$edad = 18;
$edad = (isset($edad)) ? /*el ? es else*/ $edad : 'El usuario no establecio su edad'; //isset se fija si es un numero o no
/*

isset() es una función que sirve para comprobar si una variable está definida y no es null.
*/
//forma clasica: 
//if(isset($edad)){
//    $edad = $edad;
//}else{
//    $edad = 'el usuario no establecio su edad';
//}
echo 'Edad: ' . $edad;
?>