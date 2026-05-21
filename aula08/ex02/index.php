<?php
//Função que da nome da empresa
function empresa($empresas){
    echo "Bem-Vindos a $empresas <br>";
};

//Função de status da empresa
function status($statusEmpresa){
    if ($statusEmpresa == "aberta") {
        return "Empresa esta aberta";
    }

    else {
        echo "Empresa Fechada";
    }
}

//Define os valores da function
empresa("XPTO1234");
status("fechada")

?>