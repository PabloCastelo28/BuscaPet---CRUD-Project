<?php
echo "<h2>Consultar Raças</h2>";
echo "<form method='GET' action='consultar.php'>";
echo "  <label>Digite o Nome:</label> ";
echo "  <input type='text' name='nome'> ";
echo "  <input type='submit' value='Buscar'>";
echo "</form><hr>";

if (isset($_GET['nome'])) {
    $busca = $_GET['nome'];

    $conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');

    $sql = "SELECT * FROM raca_pet WHERE nome_raca LIKE '%$busca%'";

    $resultado = $conexao->query($sql);

    echo "<h3>Resultados Encontrados:</h3>";

    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            echo "ID: " . $linha['id_raca'] . " <br> " . "Nome: " . $linha['nome_raca'] . " <br> " . "Descrição: " . $linha['desc_raca'] . "<br>";
        }
    } 
    
    else {
        echo "Nenhum registro encontrado.";
    }

    $conexao->close();
}
?>
