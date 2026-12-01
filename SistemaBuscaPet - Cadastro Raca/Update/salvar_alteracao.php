<?php

$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');

$id_raca = $_POST["id_raca"];
$nome_raca = $_POST["nome_raca"];
$desc_raca = $_POST["desc_raca"];

$sql_update = "UPDATE raca_pet SET nome_raca = '$nome_raca', desc_raca = '$desc_raca' WHERE id_raca = '$id_raca'";

if ($conexao->query($sql_update) === TRUE) {
    echo "<h2 style='color:#16a34a;'>Dados Atualizados com Sucesso!</h2>";
    echo "<p><strong>Cadastro Final no Banco:</strong></p>";
    echo "Nome: " . $nome_raca . "<br>";
    echo "Descrição: " . $desc_raca . "<br>";
} else {
    echo "Erro ao atualizar: " . $conexao->error;
}
$conexao->close();
?>
