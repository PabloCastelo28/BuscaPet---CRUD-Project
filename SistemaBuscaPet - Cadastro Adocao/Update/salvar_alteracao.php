<?php

$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');

$id_adocao = $_POST["id_adocao"];
$data_adocao = $_POST["data_adocao"];

$sql_update = "UPDATE adocoes SET data_adocao = '$data_adocao' WHERE id_adocao = '$id_adocao'";

if ($conexao->query($sql_update) === TRUE) {
    echo "<h2 style='color:#16a34a;'>Dados Atualizados com Sucesso!</h2>";
    echo "<p><strong>Cadastro Final no Banco:</strong></p>";
    echo "Data da Adoção: " . $data_adocao . "<br>";
} else {
    echo "Erro ao atualizar: " . $conexao->error;
}
$conexao->close();
?>
