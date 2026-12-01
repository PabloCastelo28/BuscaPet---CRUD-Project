<?php
echo "<h2>Consultar Adoções</h2>";
echo "<form method='GET' action='consultar.php'>";
echo "  <label>Digite o Nome do Adotante:</label> ";
echo "  <input type='text' name='nome'> ";
echo "  <input type='submit' value='Buscar'>";
echo "</form><hr>";

if (isset($_GET['nome'])) {
    $busca = $_GET['nome'];

    $conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');

    $sql = "SELECT adocoes.id_adocao, adotantes.nome_usuario, pets.nome_pet, adocoes.data_adocao FROM adocoes JOIN adotantes ON adocoes.id_adotante = adotantes.id_adotante JOIN pets ON adocoes.id_pet = pets.id_pet WHERE adotantes.nome_usuario LIKE '%$busca%'";

    $resultado = $conexao->query($sql);

    echo "<h3>Resultados Encontrados:</h3>";

    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            echo "ID: " . $linha['id_adocao'] . " <br> " . "Adotante: " . $linha['nome_usuario'] . " <br> " . "Pet: " . $linha['nome_pet'] . " <br> " . "Data: " . $linha['data_adocao'] . "<br>";
        }
    } 
    
    else {
        echo "Nenhum registro encontrado.";
    }

    $conexao->close();
}
?>
