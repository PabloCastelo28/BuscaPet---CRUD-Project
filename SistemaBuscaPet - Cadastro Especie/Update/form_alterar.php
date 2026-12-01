<?php
$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');
$id_especie = $_POST['id_especie'];

$sql = "SELECT * FROM especie_pet WHERE id_especie = '$id_especie'";
$resultado = $conexao->query($sql);

if ($resultado->num_rows > 0) {
    $registro = $resultado->fetch_assoc();
?>

<form action="salvar_alteracao.php" method="POST">

  <input type="hidden" name="id_especie" value="<?php echo $registro['id_especie']; ?>">

  <label>Nome:</label>
  <input type="text" name="nome_especie" value="<?php echo $registro['nome_especie']; ?>" required>
 
  <label>Descrição:</label>
  <input type="text" name="desc_especie" value="<?php echo $registro['desc_especie']; ?>" required>
 
  <button type="submit">Gravar Alterações</button>
</form>

<?php } else { echo "Registro não localizado."; } ?>
