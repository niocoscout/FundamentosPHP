<?php

$meses = array(
       'Enero','febrero','marzo','abril','mayo','junio',
       'julio','agosto','septiembre','octubre','noviembre','diciembre'
);

$alejandro = array('telefono' => 10101010, 'nombre' => 'carlos', 'edad' => 19);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>nada</h1>
    <ul>
        <?php
        foreach($alejandro as $dato => $valor){
            echo '<li>'. $dato. ' :' . $valor .'</li>';
        }
        ?>
   
    </ul>
</body>
</html>