<?php

// VERIFICA SE O FORMULÁRIO FOI ENVIADO
if(isset($_POST["nome"])){

    // DEFINE AS VARIÁVEIS
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $endereco = $_POST["endereco"];
    $telefone = $_POST["telefone"];
    $cargos = $_POST["cargos"];

    // SALVA O NOME DO USUÁRIO
    $_SESSION['usuario'] = $nome;

    // SALVA OS DADOS NA SESSÃO
    $_SESSION['dados'][] = [
        "nome" => $nome,
        "email" => $email,
        "endereco" => $endereco,
        "telefone" => $telefone,
        "cargos" => $cargos
    ];
}

?>

<form method="POST">

    <h1>Dados do Funcionário</h1>

    <label>Nome:</label>
    <input type="text" name="nome" placeholder="Digite seu nome">

    <label>Email:</label>
    <input type="email" name="email" placeholder="email@dominio.com">

    <label>Endereço:</label>
    <input type="text" name="endereco" placeholder="Digite seu endereço">

    <label>Telefone:</label>
    <input type="text" name="telefone" placeholder="(19) 99999 9999">

    <label>Cargos:</label>

    <select name="cargos" required>

        <option value="">Selecione um cargo</option>

        <option value="gerente">Gerente</option>
        <option value="administrador">Administrador</option>
        <option value="funcionario">Funcionário</option>

    </select>

    <button type="submit">Cadastrar</button>

</form>