<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Empresa</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .box{
            background-color: white;
            width: 100%;
            max-width: 450px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h1{
            color: #333;
            margin-bottom: 15px;
        }

        p{
            color: #666;
            margin-bottom: 15px;
            font-size: 18px;
        }

        a{
            display: inline-block;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover{
            transform: translateY(-2px);
            opacity: 0.9;
        }

    </style>

</head>
<body>

<div class="box">

    <h1>

    <?php

    // MOSTRA O NOME DO USUÁRIO
    if(isset($_SESSION['usuario'])){

        echo "Bem-vindo, " . $_SESSION['usuario'];

    }else{

        echo "Bem-vindo ao Sistema";

    }

    ?>

    </h1>

    <p>

    <?php

    // MOSTRA O ÚLTIMO CARGO CADASTRADO
    if(isset($_SESSION['dados']) && count($_SESSION['dados']) > 0){

        $ultimo = end($_SESSION['dados']);

        echo "Cargo: " . $ultimo['cargos'];

    }else{

        echo "Nenhum cargo cadastrado";

    }

    ?>

    </p>

    <a href="usuario.php">
        Preencher Dados
    </a>

</div>

</body>
</html>