<?php
session_start();
if (!isset($_SESSION['id'])) {
    echo "Você precisa estar logado para adicionar um produto.";
    echo "<br><a href='entrada.php'>Login</a>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto</title>
</head>
<body>
    <h2>Adicionar Novo Produto</h2>
    <form action="salva_produto.php" method="POST">
        <label for="nome_produto">Nome do Produto:</label>
        <input type="text" name="nome_produto" required><br><br>
        <input type="submit" value="Salvar Produto">
    </form>
    <br><a href='mostra.php'>Ver Produtos</a>
</body>
</html>