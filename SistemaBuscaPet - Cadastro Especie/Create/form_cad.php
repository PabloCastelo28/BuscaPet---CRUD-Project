<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Espécies</title>
</head>
<body>

  <h2>Cadastro de Espécies</h2>

  <form action="cadastro.php" method="POST">

    <label for="nome_especie">Nome da Espécie:</label>
    <input type="text" id="nome_especie" name="nome_especie" required>

    <br>
    <br>


    <label for="desc_especie">Descrição:</label>
    <input type="text" id="desc_especie" name="desc_especie" required>

    <br>
    <br>


    <button type="submit">Cadastrar Espécie</button>

  </form>
</body>
</html>
