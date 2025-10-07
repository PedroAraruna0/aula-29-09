<?php
session_start();
include __DIR__ . '/conexao.php';

if (!isset($_SESSION['id'])) {
    echo "Erro: Usuário não logado.";
    echo "<br><a href='entrada.php'>Login</a>";
    exit();
}

$nome_produto = $_POST['nome_produto'] ?? '';
$id_criador = $_SESSION['id'];

$comando = "INSERT INTO `produtos` (`id`, `nome`, `id_criador`) VALUES (NULL, '$nome_produto', '$id_criador')";

$sth = $conexao->prepare($comando);
$resultado = $sth->execute();

if($resultado) {
   echo "Produto ($nome_produto) salvo com sucesso!";
   echo "<br><a href='mostra.php'>Visualizar Produtos</a>";
} else {
   echo "Erro ao salvar o produto.";
}
?>