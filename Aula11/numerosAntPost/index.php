<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antecessor e Posterior</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #1a1a2e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #16213e;
            border-radius: 20px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255,255,255,0.05);
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 13px;
            color: rgba(255,255,255,0.35);
            margin-bottom: 32px;
        }

        input[type="number"] {
            width: 100%;
            padding: 14px 18px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: #fff;
            outline: none;
            transition: border 0.2s;
            margin-bottom: 12px;
        }

        input[type="number"]:focus {
            border-color: #e94560;
        }

        input::placeholder { color: rgba(255,255,255,0.25); }

        button {
            width: 100%;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            background: #e94560;
            color: #fff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        button:hover { background: #c73652; }
        button:active { transform: scale(0.98); }
    </style>
</head>
<body>
<div class="card">
    <h1>Antecessor e Posterior</h1>
    <p class="subtitle">Digite um número para ver qual é seu antecessor e posterior</p>

    <form method="POST">
        <input type="number" name="num" placeholder="Digite um número...">
        <button type="submit">Enviar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero = intval($_POST['num']); //Vai retornar o valor inteiro da variavel
        //Faz o calculo para ver o nuemro antecessor e posterior 
        $antecessor = $numero - 1;
        $posterior = $numero + 1;

        echo "<div style='margin-top: 20px; color: #fff;'>";
        echo "<h3>Resultados para o número: <strong>$numero</strong></h3>";
        echo "<p>O número antecessor é: <strong>$antecessor</strong></p>";
        echo "<p>O número posterior é: <strong>$posterior</strong></p>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>