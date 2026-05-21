<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       html, body {
            height: 100%;
            margin: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #272727;

            display: flex;
            justify-content: center;
            align-items: center;

            min-height: 100vh; /* garante altura total */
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
        .card p {
            margin: 12px 0;
            line-height: 1.6;
        }

        h2 {
            margin-bottom: 20px;
        }
        
    </style>
</head>
<body>
    <div class="card">
     <?php
            $tempoEmpresa = 5;
            $setor = "TI";
            $funcionarios = 40;

            // Tempo de empresa
            if ($tempoEmpresa < 2) {
                echo "<p>A empresa é nova.</p>";
            } else {
                echo "<p>A empresa é consolidada.</p>";
            }

            // Porte da empresa
            if ($funcionarios > 50) {
                echo "<p>A empresa é de médio porte.</p>";
            } else {
                echo "<p>A empresa é de pequeno porte.</p>";
            }

            // Setor da empresa
            switch ($setor) {
                case "TI":
                    echo "<p>Setor de Tecnologia da Informação.</p>";
                    break;
                case "RH":
                    echo "<p>Setor de Recursos Humanos.</p>";
                    break;
                case "Financeiro":
                    echo "<p>Setor Financeiro.</p>";
                    break;
                default:
                    echo "<p>Setor desconhecido.</p>";
            }

            // STATUS DA EMPRESA
            if ($tempoEmpresa > 3 && $funcionarios > 30) {
                echo "<p>Status: Empresa estável e em crescimento.</p>";
            } else {
                echo "<p>Status: Empresa em desenvolvimento.</p>";
            }
        ?>
    </div>
</body>
</html>