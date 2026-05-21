<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
         <label name="nome" >Nome: </label>
        <input type="text" name="nome" id="nome" placeholder="Digite seu nome aqui..."> <br>
         <label>Email: </label>
        <input type="email" name="email" id="email" placeholder="email@dominio.com"><br>
        <input type="submit" value="Enviar">
    </form>

    <?php
    function exbirCampo($label, $valor) {
        echo "$label : $valor <br>";

    }
    if (isset($_POST["nome"], $_POST["email"])){
        exbirCampo("Nome: ", $_POST["nome"]);
        exbirCampo("Email: ", $_POST["email"]);
    }

    ?>
    
</body>
</html>