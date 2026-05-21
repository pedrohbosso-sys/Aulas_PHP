<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Resultado da Conversão</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header>
    <h1>Conversor de Moeda</h1>
  </header>

  <main>
    <?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    var_dump($_POST);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $valor  = floatval($_POST["valor"] ?? 0);
        $dolar  = floatval($_POST["dolar"] ?? 0);
        $result = $valor / $dolar;

        echo "<h2>Resultado da conversão</h2>";
        echo "<p>Valor em Reais (R$): R$ "    . number_format($valor,  2, ',', '.') . "</p>";
        echo "<p>Cotação do Dólar: R$ "        . number_format($dolar,  2, ',', '.') . "</p>";
        echo "<p>Valor em Dólares (US$): US$ " . number_format($result, 2, '.', ',') . "</p>";
    } else {
        echo "<p>POST não recebido.</p>";
    }
    ?>

    <button onclick="window.location.href='index.php'">← Voltar</button>
  </main>

  <footer>
    <p>Conversor de Moeda &mdash; Cotação informada manualmente</p>
  </footer>

</body>
</html>