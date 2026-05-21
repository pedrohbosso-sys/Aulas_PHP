<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            justify-content: center;
            display: flex;
            border-color: blue;
            
        }
    </style>
</head>
<body>
    <table border="1">
        <tr>
            <th>Nome</th>
            <th>Cargo</th>
            <th>Salario</th>
        </tr>
    
 <?php
$funcionario = [ 
    ["nome" => "João", "cargo" => "Desenvolvedor", "salario" => 5000],
    ["nome" => "Maria", "cargo" => "Gerente", "salario" => 8000],
    ["nome" => "Pedro", "cargo" => "Analista", "salario" => 4000]
];
foreach ($funcionario as $func) { 
    echo "<tr>";
        echo "<td>" . $func["nome"] . "</td>";
        echo "<td>" . $func["cargo"] . "</td>";
        echo "<td>" . $func["salario"] . "</td>";
    echo "</tr>";
    } 
?>
    </table>
</body>
</html>