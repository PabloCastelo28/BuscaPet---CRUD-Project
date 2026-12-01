<?php
$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');
$cpf = $_POST['cpf'];

$sql = "SELECT * FROM administradores WHERE cpf = '$cpf'";
$resultado = $conexao->query($sql);

if ($resultado->num_rows > 0) {
    $registro = $resultado->fetch_assoc();
?>

<form action="salvar_alteracao.php" method="POST">

  <input type="hidden" name="cpf" value="<?php echo $registro['cpf']; ?>">

  <label>E-mail:</label>
  <input type="email" name="email" value="<?php echo $registro['email']; ?>" required>
 
  <label>Senha:</label>
  <input type="password" name="senha" value="<?php echo $registro['senha']; ?>" required>
 
  <button type="submit">Gravar Alterações</button>
</form>

<?php } else { echo "Registro não localizado."; } ?>
