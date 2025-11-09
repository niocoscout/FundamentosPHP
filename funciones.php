<?php
// function saludar($nombre){
//     echo 'saludos '. $nombre;
// }

// saludar('Carlos'); 


function calcular_area_triangulo($base, $altura){
    $resultado = ($base * $altura) /2;
    return '<br/>' . $resultado;
}

$resultado = calcular_area_triangulo(10,10);
echo "El area es: " . $resultado;
?>