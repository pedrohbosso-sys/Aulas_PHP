<?php

// VERIFICA SE EXISTEM DADOS
if(count($_SESSION['dados']) > 0){

    echo "<table>";

    echo "
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Endereço</th>
            <th>Telefone</th>
            <th>Cargo</th>
        </tr>
    ";

    // MOSTRA OS DADOS
    foreach($_SESSION['dados'] as $func){

        echo "<tr>";

        echo "<td>".$func['nome']."</td>";
        echo "<td>".$func['email']."</td>";
        echo "<td>".$func['endereco']."</td>";
        echo "<td>".$func['telefone']."</td>";
        echo "<td>".$func['cargos']."</td>";

        echo "</tr>";
    }

    echo "</table>";
}

?>