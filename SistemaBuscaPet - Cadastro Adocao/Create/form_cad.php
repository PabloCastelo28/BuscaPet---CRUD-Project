<?php
// Função para listar as funções do banco de dados e montar o <select>
function criarTabela($tabela, $retorno, $mostrar) {
    $servidor = 'localhost';
    $usuario = 'root';
    $senha = 'Home@spSENAI2025!';
    $banco = 'buscapet';
    $conexao = new mysqli($servidor, $usuario, $senha, $banco);
    if ($conexao->connect_error) {
        return "<option value=''>Erro ao carregar funções</option>";
    }
    $sql = "SELECT $retorno, $mostrar FROM $tabela";
    $resultado = $conexao->query($sql);
    $options = "";
    if ($resultado && $resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            
            $options .= "<option value='" . $linha[$retorno] . "'>" . $linha[$mostrar] . "</option>";
        }
    } else {
        $options = "<option value=''>Nenhuma função cadastrada</option>";
    }
    $conexao->close();
    return $options;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Adoções</title>
</head>
<body>

  <h2>Cadastro de Adoções</h2>

  <form action="cadastro.php" method="POST">

    <label for="id_adotante">Adotante:</label>
    <select name="id_adotante" id="id_adotante" required>
      <option value="">Selecione: adotante</option>
      <?php echo criarTabela("adotantes","id_adotante","nome_usuario"); ?>
    </select>
    
    <br>
    <br>

    <label for="id_pet">Pet:</label>
    <select name="id_pet" id="id_pet" required>
      <option value="">Selecione: pet</option>
      <?php echo criarTabela("pets","id_pet","nome_pet"); ?>
    </select>
    
    <br>
    <br>

    <label for="data_adocao">Data da Adoção:</label>
    <input type="date" id="data_adocao" name="data_adocao" required>

    <br>
    <br>


    <button type="submit">Cadastrar Adoção</button>

  </form>
</body>
</html>
