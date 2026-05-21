<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Alunos</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #f4f3ff;
            padding: 2rem;
        }

        form {
            background: #fff;
            border: 1px solid #e0dff5;
            border-radius: 12px;
            padding: 2rem 2.5rem;
            width: 100%;
            max-width: 480px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #555;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            color: #222;
            background: #fff;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #7F77DD;
            box-shadow: 0 0 0 3px #7F77DD22;
        }

        input[type="submit"] {
            background: #534AB7;
            color: #fff;
            border: none;
            height: 40px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #3C3489;
        }

        input[type="reset"] {
            background: transparent;
            border: 1px solid #ccc;
            height: 40px;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
            cursor: pointer;
        }

        input[type="reset"]:hover {
            background: #f5f5f5;
        }

        .tabela {
            margin-top: 30px;
            width: 100%;
            max-width: 900px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #534AB7;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #f3f0ff;
        }
    </style>
</head>

<body>

<?php
session_start();

if(!isset($_SESSION['alunos'])){
    $_SESSION['alunos'] = [];
}

if(isset($_POST["nome"])){

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $endereco = $_POST["endereco"];
    $interesse = $_POST["interesse"];

    $_SESSION['alunos'][] = [
        "nome" => $nome,
        "email" => $email,
        "endereco" => $endereco,
        "interesse" => $interesse
    ];
}
?>

<!-- Formulário -->
<form method="POST">

    <h1>Cadastro do Aluno</h1>

    <label>Nome:</label>
    <input type="text" name="nome" placeholder="Digite seu nome aqui..." required>

    <label>Email:</label>
    <input type="email" name="email" placeholder="email@dominio.com" required>

    <label>Endereço:</label>
    <input type="text" name="endereco" placeholder="Digite seu endereço" required>

    <label>Senha:</label>
    <input type="password" name="senha" required>

    <label>Curso de Interesse</label>

    <!-- SELECT CORRIGIDO -->
    <select name="interesse" required>

        <option value="">Escolha um curso</option>

        <option value="Python">Estudar Python</option>
        <option value="JAVA">Estudar JAVA</option>
        <option value="PHP">Estudar PHP</option>
        <option value="JavaScript">Estudar JavaScript</option>
        <option value="TypeScript">Estudar TypeScript</option>
        <option value="C#">Estudar C#</option>

    </select>

    <input type="submit" value="Enviar">

    <input type="reset" value="Limpar">

</form>

<?php

// MOSTRAR TABELA
if(count($_SESSION['alunos']) > 0){

    echo "<div class='tabela'>";

    echo "<table>";

    echo "
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Endereço</th>
            <th>Curso</th>
        </tr>
    ";

    foreach($_SESSION['alunos'] as $aluno){

        echo "<tr>";

        echo "<td>".$aluno['nome']."</td>";
        echo "<td>".$aluno['email']."</td>";
        echo "<td>".$aluno['endereco']."</td>";
        echo "<td>".$aluno['interesse']."</td>";

        echo "</tr>";
    }

    echo "</table>";

    echo "</div>";
}

?>

</body>
</html>