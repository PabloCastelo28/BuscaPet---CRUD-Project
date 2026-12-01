<?php

$conexao = new mysqli(
    'localhost',
    'root',
    'Home@spSENAI2025!',
    'buscapet'
);

$cpf = $_POST['cpf'];

$sql = "DELETE FROM administradores WHERE cpf = '$cpf'";

if ($conexao->query($sql)) {
    echo "Cadastro de Administrador excluído com sucesso!";
} else {
    echo "Erro ao excluir: " . $conexao->error;
}

$conexao->close();

?>
