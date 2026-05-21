<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>

   <style>
    table {
        border-collapse: collapse;
        margin-top: 15px;
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #0b1f5e; /* azul escuro */
        color: white;
    }

    td {
        background-color: #3b82f6; /* azul principal */
        color: white;
    }

    tr:nth-child(even) td {
        background-color: #2563eb; /* azul um pouco mais escuro */
    }

    tr:hover td {
        background-color: #60a5fa; /* azul mais claro no hover */
        color: #000;
        transition: 0.2s;
    }
</style>
</head>
<body>

    <div class="container">
        <?php 
            $numero = 9;
            echo "<h2>Tabuada do $numero</h2>";

            echo "<table>";
            echo "<tr><th>Conta</th><th>Resultado</th></tr>";

            for ($i = 0; $i <= 10; $i++) {
                $resultado = $numero * $i;
                echo "<tr>";
                echo "<td>$numero x $i</td>";
                echo "<td>$resultado</td>";
                echo "</tr>";
            }

            echo "</table>";
        ?>
    </div>

</body>
</html>