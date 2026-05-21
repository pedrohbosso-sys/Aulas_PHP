<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        table {
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
        }
    </style>
</head>
<body>

<h1>Lista de dados da empresa</h1>

<table>
    <tr>
        <th>Funcionarios</th>
        <th>Produtos</th>
    </tr>

<?php
//Define o a variavel empresa com chame e valor
$empresa = [
    ["funcionarios" => "Pedro", "produtos" => "Pc gamer"],
    ["funcionarios" => "Maria", "produtos" => "Ps5"],
    ["funcionarios" => "João", "produtos" => "Celular"]
];

//Foreach para trazer os dados da empresa em formato de tabela 
foreach ($empresa as $func) { 
    echo "<tr>";
        echo "<td>" . $func["funcionarios"] . "</td>";
        echo "<td>" . $func["produtos"] . "</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>