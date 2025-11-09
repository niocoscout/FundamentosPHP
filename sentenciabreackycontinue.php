<?php

$meses = array(
       'Enero','febrero','marzo','abril','mayo','junio',
       'julio','agosto','septiembre','octubre','noviembre','diciembre'
);

foreach($meses as $mes){

    if($mes == 'marzo'){
        break;
    }
    echo $mes . '<br/>';


}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        <?php
           foreach($meses as $mes){

    if($mes == 'marzo'){
        continue;
    }
    echo $mes . '<br/>';


}
        ?>
    </h1>
</body>
</html>