<?php
session_start();
include __DIR__ . '/conexao.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$comando = "SELECT `id`, `nome` FROM `usuarios` WHERE `email` LIKE '$email' AND `senha` LIKE '$senha'";

$resultado = $conexao->query($comando);
$linha = $resultado->fetch(PDO::FETCH_ASSOC);

if($linha) {
    $_SESSION['id'] = $linha['id'];
    $_SESSION['nome'] = $linha['nome'];
    echo "Bem vindo, {$linha['nome']}";
    echo "<br><a href='mostra.php'>Visualizar Produtos</a>";
    echo "<br><a href='cadastro_produto.php'>Adicionar Produto</a>";
    echo "<br><a href='sair.php'>Sair</a>";
} else {
    echo "Usuário ou senha inválidos";
    echo "<br><a href='entrada.php'>Tentar novamente</a>";
}
?>