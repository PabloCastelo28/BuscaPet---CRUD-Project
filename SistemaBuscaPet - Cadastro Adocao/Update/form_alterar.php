<?php
$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');
$id_adocao = $_POST['id_adocao'];

$sql = "SELECT * FROM adocoes WHERE id_adocao = '$id_adocao'";
$resultado = $conexao->query($sql);

if ($resultado->num_rows > 0) {
    $registro = $resultado->fetch_assoc();
?>

<form action="salvar_alteracao.php" method="POST">

  <input type="hidden" name="id_adocao" value="<?php echo $registro['id_adocao']; ?>">

  <label>Data da Adoção:</label>
  <input type="date" name="data_adocao" value="<?php echo $registro['data_adocao']; ?>" required>
 
  <button type="submit">Gravar Alterações</button>
</form>

<?php } else { echo "Registro não localizado."; } ?>
