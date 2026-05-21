<?php 
//tabuada 
$numero = 9; // numero da tabuada
echo "Tabuada do $numero:<br>";
for ($i = 0; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo "$numero x $i = $resultado<br>";
}
?>