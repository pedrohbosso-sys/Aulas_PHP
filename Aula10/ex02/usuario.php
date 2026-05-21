<?php

session_start();

// CRIA ARRAY CASO NÃO EXISTA
if(!isset($_SESSION['dados'])){
    $_SESSION['dados'] = [];
}

// RESETA A TABELA
if(isset($_POST['resetar'])){
    $_SESSION['dados'] = [];
}
// DEFINE O TEMA PADRÃO
if(!isset($_SESSION['tema'])){
    $_SESSION['tema'] = "claro";
}

// ALTERA O TEMA
if(isset($_POST['tema'])){

    if($_SESSION['tema'] == "claro"){
        $_SESSION['tema'] = "escuro";
    }
    else{
        $_SESSION['tema'] = "claro";
    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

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
            padding: 30px;
        }

       
        .cadastro{
            width: 100%;
            max-width: 450px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
        }

        h1{
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label{
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #444;
        }

        input,
        select{
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        button{
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            opacity: 0.9;
        }

        table{
            width: 90%;
            margin: 40px auto;
            border-collapse: collapse;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.15);
        }

        th{
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            padding: 15px;
        }

        td{
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .voltar{
            display: block;
            width: 100%;
            max-width: 450px;
            margin: 20px auto;
            text-align: center;
            padding: 12px;
            background: linear-gradient(135deg, #ff9966, #ff5e62);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .resetar{
            display: block;
            width: 100%;
            max-width: 450px;
            margin: 20px auto;
            text-align: center;
            padding: 12px;
            background: linear-gradient(135deg, #ff9966, #ff5e62);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

    </style>

</head>
<body class="<?=$_SESSION['tema']?>">

<?php

include "cadastro.php";
include "tabela.php";

?>

<form method="POST">

    <button type="submit" name="resetar" class="resetar">
        Resetar Tabela
    </button>

</form>

<a href="index.php" class="voltar">
    Voltar para Página Inicial
</a>


</body>
</html>