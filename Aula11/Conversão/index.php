<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Conversor de Moeda</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header>
    <h1>Conversor de Moeda</h1>
  </header>

  <main>
    <h2>Real → Dólar</h2>
    <p>Informe o valor em reais e a cotação atual do dólar para realizar a conversão.</p>

    <form action="resultado.php" method="POST">

      <label for="valor">Valor em Reais (R$)</label>
      <input type="number" id="valor" name="valor" placeholder="Ex: 1500.00" step="0.01" min="0" required />

      <label for="dolar">Cotação do Dólar (R$)</label>
      <input type="number" id="dolar" name="dolar" placeholder="Ex: 5.25" step="0.01" min="0.01" required />

      <input type="submit" value="Converter" />
      <input type="reset"  value="Limpar"    />

    </form>
  </main>

  <footer>
    <p>Conversor de Moeda &mdash; Cotação informada manualmente</p>
  </footer>

</body>
</html>