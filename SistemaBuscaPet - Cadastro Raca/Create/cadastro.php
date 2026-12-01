<?php

$nome_raca = $_POST["nome_raca"];
$desc_raca = $_POST["desc_raca"];

$servidor = 'localhost';
$usuario = 'root';
$senha = 'Home@spSENAI2025!';
$banco = 'buscapet';

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

$sql = "INSERT INTO raca_pet 
(nome_raca, desc_raca) 
VALUES 
('$nome_raca', '$desc_raca')";

if($conexao->query($sql) === TRUE) {
    echo "<h2>Cadastro de Raça realizado com sucesso!</h2>";
    echo "<p>Dados registrados:</p>";
    echo "Nome da Raça: " . $nome_raca . "<br>";
    echo "Descrição: " . $desc_raca . "<br>";
} else {
    echo "Erro ao cadastrar: " . $conexao->error;
}

$conexao->close();
?>
