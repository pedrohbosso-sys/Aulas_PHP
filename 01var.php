<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Informações Pessoais</h1>
    <?php
    $nome = "Pedro";
    $idade = 17;
    $telefone = "11987654321";
    $estadoCivil = true;

    $solteiro = $estadoCivil ? "Sim" : "Não";

    echo "<p>Meu nome é $nome</br>
      tenho $idade anos</br>
      meu telefone é $telefone</br>
      sou solteiro: $solteiro </p>";
    ?>
</body>
</html>