<?php

$conexao = new mysqli(
    'localhost',
    'root',
    'Home@spSENAI2025!',
    'buscapet'
);

$id_especie = $_POST['id_especie'];

$sql = "DELETE FROM especie_pet WHERE id_especie = '$id_especie'";

if ($conexao->query($sql)) {
    echo "Cadastro de Espécie excluído com sucesso!";
} else {
    echo "Erro ao excluir: " . $conexao->error;
}

$conexao->close();

?>
