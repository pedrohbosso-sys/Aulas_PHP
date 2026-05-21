<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            
        }
        h1 {
            color: #333;
        }
        p {
            font-size: 18px;
            line-height: 1.6;
        }
        .card {
            border: 1px solid #ccc;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-top: red 5px solid;
            border-left: green 5px solid;
            border-right: blue 5px solid;
            border-bottom: yellow 5px solid;
        }
        .card :hover {
            transform: scale(1.02);
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <h1>Dados da Empresa</h1>

    <div class="card"> <?php
      // String
    $nome = "InovaTech Soluções Digitais";
    // Inteiro
    $funcionarios = 10;
    // String (telefone normalmente é string)
    $telefone = "11987654321";
    // Float (número decimal)
    $faturamentoMensal = 25999.75;
    // Boolean (verdadeiro ou falso)
    $empresaAtiva = true;
    

    $ativa = $empresaAtiva ? "Sim" : "Não";

    echo "<p>Nome da empresa: $nome</br>
      tenho $funcionarios funcionários</br>
      meu telefone é $telefone</br>
      o faturamento mensal é R$ $faturamentoMensal</br>
      a empresa está ativa: $ativa </p>";
    ?></div>
   
    
</body>
</html>