<?php

$conexao = new mysqli(
    'localhost',
    'root',
    'Home@spSENAI2025!',
    'buscapet'
);

$id_adocao = $_POST['id_adocao'];

$sql = "DELETE FROM adocoes WHERE id_adocao = '$id_adocao'";

if ($conexao->query($sql)) {
    echo "Cadastro de Adoção excluído com sucesso!";
} else {
    echo "Erro ao excluir: " . $conexao->error;
}

$conexao->close();

?>
