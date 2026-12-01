<?php
$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');
$id_raca = $_POST['id_raca'];

$sql = "SELECT * FROM raca_pet WHERE id_raca = '$id_raca'";
$resultado = $conexao->query($sql);

if ($resultado->num_rows > 0) {
    $registro = $resultado->fetch_assoc();
?>

<form action="salvar_alteracao.php" method="POST">

  <input type="hidden" name="id_raca" value="<?php echo $registro['id_raca']; ?>">

  <label>Nome:</label>
  <input type="text" name="nome_raca" value="<?php echo $registro['nome_raca']; ?>" required>
 
  <label>Descrição:</label>
  <input type="text" name="desc_raca" value="<?php echo $registro['desc_raca']; ?>" required>
 
  <button type="submit">Gravar Alterações</button>
</form>

<?php } else { echo "Registro não localizado."; } ?>
