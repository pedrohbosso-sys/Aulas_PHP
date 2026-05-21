<?php
$funcionarios = 120;

if ($funcionarios < 50) {
    echo "A empresa de pequeno porte.";
} 
elseif ($funcionarios < 100) {
    echo "A empresa de médio porte.";
} else 
{
    echo "A empresa de grande porte.";
}
?>