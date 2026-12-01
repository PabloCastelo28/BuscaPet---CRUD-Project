<?php

$nome_especie = $_POST["nome_especie"];
$desc_especie = $_POST["desc_especie"];

$servidor = 'localhost';
$usuario = 'root';
$senha = 'Home@spSENAI2025!';
$banco = 'buscapet';

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

$sql = "INSERT INTO especie_pet 
(nome_especie, desc_especie) 
VALUES 
('$nome_especie', '$desc_especie')";

if($conexao->query($sql) === TRUE) {
    echo "<h2>Cadastro de Espécie realizado com sucesso!</h2>";
    echo "<p>Dados registrados:</p>";
    echo "Nome da Espécie: " . $nome_especie . "<br>";
    echo "Descrição: " . $desc_especie . "<br>";
} else {
    echo "Erro ao cadastrar: " . $conexao->error;
}

$conexao->close();
?>
