<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tabuada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1e1e1e;
            color: white;

            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #4CAF50;
        }

        table {
            border-collapse: collapse;
            width: 300px;
            margin: auto;
            background-color: #2c2c2c;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #4CAF50;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #444;
        }

        tr:hover {
            background-color: #3a3a3a;
        }

        .par {
            color: #00ffcc;
        }

        .impar {
            color: #ff7675;
        }
    </style>
</head>
<body>

<div class="card">

<?php 
// tabuada do $numero
$numero = 3; // numero da tabuada

echo "<h2>Tabuada do $numero:</h2>";

//Faz a tabela da tabuada
echo "<table>";
echo "<tr>
        <th>Conta</th>
        <th>Resultado</th>
        <th>Tipo</th>
      </tr>";

      //Tabuada do $numero
for ($i = 0; $i <= 10; $i++) {
    $resultado = $numero * $i;

    echo "<tr>";
    echo "<td>$numero x $i</td>";
    echo "<td>$resultado</td>";


//Verifica se o numero é par ou ímpar
    if ($resultado % 2 == 0) {
        echo "<td class='par'>O resultado é par.</td>";
    } else {
        echo "<td class='impar'>O resultado é ímpar.</td>";
    }

    echo "</tr>";
}

echo "</table>";
?>

</div>

</body>
</html>