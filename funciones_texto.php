<?php
$texto = 'Hola Carlos  \n';

echo htmlspecialchars($texto); //para evitar inyeccion de codigo js
echo trim($texto); //elimina espacios al inicio y final 
echo strlen($texto); //calcula cuantos caracteres tiene un string
$texto2 = substr($texto,1,4); //variable, desde donde corta y donde queres que termine de cortar.
echo $texto2;
echo strtoupper($texto); //convierte a mayus
echo strtolower($texto); //convierte a minus
echo strpos($texto,'l'); //busca en que posicion esta una letra o caracter.
?>