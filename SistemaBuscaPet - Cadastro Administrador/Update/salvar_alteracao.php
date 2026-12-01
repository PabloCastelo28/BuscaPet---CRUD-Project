<?php

$conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'buscapet');

$cpf = $_POST["cpf"];
$email = $_POST["email"];
$senha_user = $_POST["senha"];

$sql_update = "UPDATE administradores SET email = '$email', senha = '$senha_user' WHERE cpf = '$cpf'";

if ($conexao->query($sql_update) === TRUE) {
    echo "<h2 style='color:#16a34a;'>Dados Atualizados com Sucesso!</h2>";
    echo "<p><strong>Cadastro Final no Banco:</strong></p>";
    echo "E-mail: " . $email . "<br>";
    echo "Senha: " . $senha_user . "<br>";
} else {
    echo "Erro ao atualizar: " . $conexao->error;
}
$conexao->close();
?>
