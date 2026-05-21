<?php
function calcularTempoEmpresa($anofundacao, $anoAtual){
    return $anoAtual - $anofundacao;
}
echo calcularTempoEmpresa(2015, 2026);

// echo "Tempo da empresa: $tempo anos";

?>