<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise de Salário</title>

<style>

    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body{
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(135deg, #000000, #111111, #1a1a1a);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .container{
        width: 100%;
        max-width: 520px;
        background: rgba(15, 15, 15, 0.95);
        border: 2px solid #d4af37;
        border-radius: 25px;
        padding: 30px;
        box-shadow:
            0 0 15px #d4af37,
            0 0 35px rgba(212, 175, 55, 0.6),
            0 0 60px rgba(212, 175, 55, 0.3);
        backdrop-filter: blur(10px);
    }

    .form-box{
        background: #111111;
        border: 1px solid #d4af37;
        border-radius: 20px;
        padding: 25px;
    }

    label{
        color: #ffd700;
        font-size: 20px;
        font-weight: bold;
        display: block;
        margin-bottom: 12px;
        text-shadow: 0 0 8px rgba(255, 215, 0, 0.8);
    }

    input{
        width: 100%;
        padding: 16px;
        border: 2px solid #d4af37;
        border-radius: 12px;
        background: #000000;
        color: #ffffff;
        font-size: 22px;
        outline: none;
        margin-bottom: 22px;
        transition: 0.3s;
    }

    input:focus{
        box-shadow:
            0 0 10px #ffd700,
            0 0 25px rgba(255, 215, 0, 0.6);
        transform: scale(1.01);
    }

    p{
        color: #e5e5e5;
        font-size: 17px;
        margin-bottom: 20px;
        line-height: 28px;
    }

    strong{
        color: #ffd700;
    }

    button{
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(90deg, #b8860b, #ffd700, #b8860b);
        color: black;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        box-shadow:
            0 0 10px rgba(255, 215, 0, 0.7),
            0 0 25px rgba(255, 215, 0, 0.5);
    }

    button:hover{
        transform: translateY(-3px) scale(1.02);
        box-shadow:
            0 0 15px #ffd700,
            0 0 40px rgba(255, 215, 0, 0.8);
    }

    .resultado{
        margin-top: 30px;
        background: #0a0a0a;
        border: 2px solid #ffd700;
        border-radius: 20px;
        padding: 25px;
        box-shadow:
            0 0 15px rgba(255, 215, 0, 0.5),
            inset 0 0 10px rgba(255, 215, 0, 0.2);
    }

    .resultado h2{
        color: #ffd700;
        font-size: 38px;
        margin-bottom: 20px;
        text-align: center;
        text-shadow:
            0 0 10px rgba(255, 215, 0, 0.9),
            0 0 25px rgba(255, 215, 0, 0.5);
    }

    .resultado p{
        color: #ffffff;
        font-size: 21px;
        margin-bottom: 16px;
    }

    .resultado strong{
        color: #ffd700;
        text-shadow: 0 0 8px rgba(255, 215, 0, 0.7);
    }

</style>
</head>
<body>

<div class="container">

    <div class="form-box">

        <form method="POST">

            <label>Salário R$:</label>

            <input type="number" name="salario" step="0.01" required>

            <p>
                Considerando o salário mínimo de 
                <strong>R$ 1.621,00</strong>
            </p>

            <button type="submit">Analisar</button>

        </form>

    </div>

    <?php

        if(isset($_POST['salario'])){

            $salario = floatval($_POST['salario']);

            $salarioMinimo = 1621;

            $quantidade = floor($salario / $salarioMinimo);

            $sobra = $salario % $salarioMinimo;

    ?>

        <div class="resultado">

            <h2>Análise do Salário</h2>

            <p>
                Quem recebe um salário de 
                <strong>
                    R$ <?php echo number_format($salario, 2, ',', '.'); ?>
                </strong>
            </p>

            <p>
                Ganha 
                <strong><?php echo $quantidade; ?></strong>
                salário(s) mínimo(s)
            </p>

            <p>
                E sobra:
                <strong>
                    R$ <?php echo number_format($sobra, 2, ',', '.'); ?>
                </strong>
            </p>

        </div>

    <?php } ?>

</div>

</body>
</html>