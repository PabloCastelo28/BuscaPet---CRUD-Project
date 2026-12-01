<?php
echo "<h2>Consultar Espécies</h2>";
echo "<form method='GET' action='consultar.php'>";
echo "  <label>Digite o Nome:</label> ";
echo "  <input type='text' name='nome'> ";
echo "  <input type='submit' value='Buscar'>";
echo "</form><hr>";

if (isset($_GET['nome'])) {
    $busca = $_GET['nome'];

    $conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');

    $sql = "SELECT * FROM especie_pet WHERE nome_especie LIKE '%$busca%'";

    $resultado = $conexao->query($sql);

    echo "<h3>Resultados Encontrados:</h3>";

    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            echo "ID: " . $linha['id_especie'] . " <br> " . "Nome: " . $linha['nome_especie'] . " <br> " . "Descrição: " . $linha['desc_especie'] . "<br>";
        }
    } 
    
    else {
        echo "Nenhum registro encontrado.";
    }

    $conexao->close();
}
?>
