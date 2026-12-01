<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Administradores</title>
</head>
<body>

  <h2>Cadastro de Administradores</h2>

  <form action="cadastro.php" method="POST">

    <label for="nome_adm">Nome do Administrador:</label>
    <input type="text" id="nome_adm" name="nome_adm" required>

    <br>
    <br>


    <label for="cpf">CPF:</label>
    <input type="text" id="cpf" name="cpf" required>

    <br>
    <br>


    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" required>

    <br>
    <br>


    <label for="senha">Senha:</label>
    <input type="password" id="senha" name="senha" required>

    <br>
    <br>


    <button type="submit">Cadastrar Administrador</button>

  </form>
</body>
</html>
