<?php

$id_adotante = $_POST["id_adotante"];
$id_pet = $_POST["id_pet"];
$data_adocao = $_POST["data_adocao"];

$servidor = 'localhost';
$usuario = 'root';
$senha = 'Home@spSENAI2025!';
$banco = 'buscapet';

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

$sql = "INSERT INTO adocoes 
(id_adotante, id_pet, data_adocao) 
VALUES 
('$id_adotante', '$id_pet', '$data_adocao')";

if($conexao->query($sql) === TRUE) {
    echo "<h2>Cadastro de Adoção realizado com sucesso!</h2>";
    echo "<p>Dados registrados:</p>";
    echo "ID - Adotante: " . $id_adotante . "<br>";
    echo "ID - Pet: " . $id_pet . "<br>";
    echo "Data da Adoção: " . $data_adocao . "<br>";
} else {
    echo "Erro ao cadastrar: " . $conexao->error;
}

$conexao->close();
?>
