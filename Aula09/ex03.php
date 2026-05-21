<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="Post">
         <label name="nome" >Nome: </label>
        <input type="text" name="nome" id="nome" placeholder="Digite seu nome aqui..."> <br>
         <label>Email: </label>
        <input type="email" name="email" id="email" placeholder="email@dominio.com"><br>
        <label >Menssagem: </label>
        <input type="text" name="msg" id="msg">
        <input type="reset" value="Limpar">
        <input type="submit" value="Enviar">    
    </form>
    <h2>Dados Recebidos: </h2>
    <hr>
    <?php
    //Decarando as variaveis
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $msg = $_POST["msg"];

    //Exibindo as informações
    echo "Nome: $nome <br>";
    echo "E-mail: $email <br>";
    echo "Menssagem: $msg <br>"
    ?>

    
</body>
</html>