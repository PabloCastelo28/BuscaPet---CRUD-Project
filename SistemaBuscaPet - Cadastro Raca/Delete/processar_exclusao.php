<?php

$conexao = new mysqli(
    'localhost',
    'root',
    'Home@spSENAI2025!',
    'buscapet'
);

$id_raca = $_POST['id_raca'];

$sql = "DELETE FROM raca_pet WHERE id_raca = '$id_raca'";

if ($conexao->query($sql)) {
    echo "Cadastro de Raça excluído com sucesso!";
} else {
    echo "Erro ao excluir: " . $conexao->error;
}

$conexao->close();

?>
