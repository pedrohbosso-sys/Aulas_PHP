<?php
$resultado = "";

if (isset($_POST['sortear'])) {
    $numeros = [];
    while (count($numeros) < 6) {
        $n = mt_rand(1, 60);
        if (!in_array($n, $numeros)) {
            $numeros[] = $n;
        }
    }
    sort($numeros);
    $resultado = implode('-', $numeros);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mega-Sena</title>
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
            text-align: center;
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 32px;
        }

        .resultado {
            font-size: 32px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 32px;
            min-height: 44px;
        }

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
        <h1>Sorteador Mega-Sena</h1>

        <div class="resultado">
            <?= $resultado ?: "Clique para sortear" ?>
        </div>

        <form method="POST">
            <button type="submit" name="sortear">Sortear</button>
        </form>
    </div>
</body>
</html>