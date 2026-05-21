<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reajuste de Preços</title>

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
        max-width: 550px;
        background: rgba(15, 15, 15, 0.95);
        border: 2px solid #d4af37;
        border-radius: 25px;
        padding: 30px;
        box-shadow:
            0 0 15px #d4af37,
            0 0 35px rgba(212, 175, 55, 0.6),
            0 0 60px rgba(212, 175, 55, 0.3);
    }

    .form-box{
        background: #c9c5da;
        border-radius: 20px;
        padding: 25px;
    }

    h1{
        color: #ffd700;
        text-align: center;
        margin-bottom: 25px;
        font-size: 40px;
        text-shadow:
            0 0 10px rgba(255, 215, 0, 0.9),
            0 0 25px rgba(255, 215, 0, 0.5);
    }

    label{
        color: black;
        font-size: 18px;
        font-weight: bold;
        display: block;
        margin-bottom: 12px;
    }

    input[type="number"]{
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: 10px;
        background: white;
        color: black;
        font-size: 22px;
        outline: none;
        margin-bottom: 22px;
    }

    .label-range{
        display: inline-block;
        background: #a8a0c8;
        color: black;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 18px;
        margin-bottom: 18px;
    }

    #valorRange{
        font-weight: bold;
    }

    input[type="range"]{
        width: 100%;
        margin-top: 10px;
        margin-bottom: 25px;
        cursor: pointer;
        accent-color: #2563eb;
    }

    button{
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: 10px;
        background: #4caf50;
        color: white;
        font-size: 22px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover{
        background: #43a047;
    }

    .resultado{
        margin-top: 30px;
        background: white;
        border-radius: 20px;
        padding: 25px;
    }

    .resultado h2{
        color: #392c9e;
        font-size: 35px;
        margin-bottom: 20px;
    }

    .resultado p{
        color: black;
        font-size: 22px;
        margin-bottom: 16px;
        line-height: 35px;
    }

    .resultado strong{
        color: black;
    }

</style>
</head>
<body>

<div class="container">

    <h1>Reajustador de Preços</h1>

    <div class="form-box">

        <form method="POST">

            <label>Preço do Produto:</label>

            <input type="number" name="preco" step="0.01" required>

            <label class="label-range">
                Percentual de Reajuste 
                <span id="valorRange">15%</span>
            </label>

            <input 
                type="range" 
                name="percentual" 
                min="0" 
                max="100" 
                value="15"
                id="range"
            >

            <button type="submit">
                Calcular Reajuste
            </button>

        </form>

    </div>

    <?php

        if(isset($_POST['preco'])){

            $preco = floatval($_POST['preco']);

            $percentual = floatval($_POST['percentual']);

            $valorReajuste = ($preco * $percentual) / 100;

            $novoPreco = $preco + $valorReajuste;

    ?>

        <div class="resultado">

            <h2>Resultado do Reajuste</h2>

            <p>
                O produto que custava 
                <strong>
                    R$ <?php echo number_format($preco, 2, ',', '.'); ?>
                </strong>
            </p>

            <p>
                Com reajuste de 
                <strong>
                    <?php echo number_format($percentual, 2, ',', '.'); ?>%
                </strong>
            </p>

            <p>
                Passará a custar 
                <strong>
                    R$ <?php echo number_format($novoPreco, 2, ',', '.'); ?>
                </strong>
            </p>

        </div>

    <?php } ?>

</div>

<script>

    const range = document.getElementById("range");
    const valor = document.getElementById("valorRange");

    range.addEventListener("input", function(){

        valor.innerHTML = range.value + "%";

    });

</script>

</body>
</html>