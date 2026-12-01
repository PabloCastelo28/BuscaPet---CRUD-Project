<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Raças</title>
</head>
<body>

  <h2>Cadastro de Raças</h2>

  <form action="cadastro.php" method="POST">

    <label for="nome_raca">Nome da Raça:</label>
    <input type="text" id="nome_raca" name="nome_raca" required>

    <br>
    <br>


    <label for="desc_raca">Descrição:</label>
    <input type="text" id="desc_raca" name="desc_raca" required>

    <br>
    <br>


    <button type="submit">Cadastrar Raça</button>

  </form>
</body>
</html>
