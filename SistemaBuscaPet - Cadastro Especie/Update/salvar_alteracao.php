<?php

$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');

$id_especie = $_POST["id_especie"];
$nome_especie = $_POST["nome_especie"];
$desc_especie = $_POST["desc_especie"];

$sql_update = "UPDATE especie_pet SET nome_especie = '$nome_especie', desc_especie = '$desc_especie' WHERE id_especie = '$id_especie'";

if ($conexao->query($sql_update) === TRUE) {
    echo "<h2 style='color:#16a34a;'>Dados Atualizados com Sucesso!</h2>";
    echo "<p><strong>Cadastro Final no Banco:</strong></p>";
    echo "Nome: " . $nome_especie . "<br>";
    echo "Descrição: " . $desc_especie . "<br>";
} else {
    echo "Erro ao atualizar: " . $conexao->error;
}
$conexao->close();
?>
