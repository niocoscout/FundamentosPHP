<?php
$meses = array(
       'Enero','febrero','marzo','abril','mayo','junio',
       'julio','agosto','septiembre','octubre','noviembre','diciembre'
);

$numero = array(1,3,4,7,0,10);
rsort($numero); //ordenar de forma ascendente 1 a 100 o de a la z  y rsort desendente



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meses del Año</title>
</head>
<body>
    <h1>Meses del AÑO</h1>
    <ul>
        <?php 
        foreach($numero as $num){ //foreach solo sirve para arreglos
           echo '<li>' . $num . '</>';
        }
        ?>
    </ul>
</body>
</html>
