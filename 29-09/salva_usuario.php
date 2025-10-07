<?php
include __DIR__ . '/conexao.php';

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$comando = "INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES (NULL, '$nome', '$email', '$senha')";

$sth = $conexao->prepare($comando);
$resultado = $sth->execute();

if($resultado) {
   echo "Usuário ($nome) salvo com sucesso!";
   echo "<br><a href='entrada.php'>Fazer Login</a>";
} else {
   echo "Erro ao salvar o usuário.";
}
?>