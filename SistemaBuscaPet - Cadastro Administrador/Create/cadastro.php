<?php

$nome_adm = $_POST["nome_adm"];
$cpf = $_POST["cpf"];
$email = $_POST["email"];
$senha_user = $_POST["senha"];

$servidor = 'localhost';
$usuario = 'root';
$senha = 'Home@spSENAI2025!';
$banco = 'buscapet';

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

$sql = "INSERT INTO administradores 
(nome_adm, cpf, email, senha) 
VALUES 
('$nome_adm', '$cpf', '$email', '$senha_user')";

if($conexao->query($sql) === TRUE) {
    echo "<h2>Cadastro de Administrador realizado com sucesso!</h2>";
    echo "<p>Dados registrados:</p>";
    echo "Nome do Administrador: " . $nome_adm . "<br>";
    echo "CPF: " . $cpf . "<br>";
    echo "E-mail: " . $email . "<br>";
    echo "Senha: " . $senha_user . "<br>";
} else {
    echo "Erro ao cadastrar: " . $conexao->error;
}

$conexao->close();
?>
