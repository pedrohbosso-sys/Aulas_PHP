<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Desafio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #272727;
            display: flex;
        justify-content: center;
        align-items: center;     
        }

        .card {
            background-color: #111;
            color: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
            box-shadow: 0 0 20px rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(0, 150, 255, 0.6);
            background-color: #1a1a1a;
        }

        h2 {
            margin-bottom: 20px;
        }
        
    </style>
</head>
<body>
    <div class="card">
    <?php
    //Variaveis
        $empresa = "Empresa xpto123";
        $funcionarios = 40;
        $funcionariosDemitidos = 10;
        $anosEmpresa = 5;

        //Faz o calculo dos funcionarios ativos e da media de funcionarios por ano
        
        $funcionariosAtivos = $funcionarios - $funcionariosDemitidos; 
        
        $mediaFuncionarios = $funcionarios / $anosEmpresa;
        
        //Mostrando as informações
        echo "<h2>Dados da empresa $empresa</h2>";

        echo "<p>A empresa $empresa tem $funcionariosAtivos funcionários ativos.</p>";

        echo "<p>Foram demitidos $funcionariosDemitidos funcionários.</p>";

        echo "<p>Na empresa restam $funcionariosAtivos funcionários ativos.</p>";

        echo "<p>A média de funcionários por ano é de $mediaFuncionarios funcionários por ano.</p>";

        if ($funcionariosDemitidos > ($funcionarios / 2)) {
            echo "<p>A empresa $empresa teve um aumento nas demissões.</p>";
        } else {
            echo "<p>A empresa $empresa tem uma quantidade de demissões aceitável.</p>";
        }
    ?>
    </div>
    
</body>
</html>