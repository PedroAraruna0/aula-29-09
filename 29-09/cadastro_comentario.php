<?php
session_start();
include __DIR__ . '/conexao.php';

if (!isset($_SESSION['id'])) {
    echo "Você precisa estar logado para comentar.";
    echo "<br><a href='entrada.php'>Login</a>";
    exit();
}

$id_produto = $_GET['id_produto'] ?? $_POST['id_produto'] ?? '';

if (empty($id_produto)) {
    echo "Erro: ID do produto não especificado.";
    echo "<br><a href='mostra.php'>Voltar para Produtos</a>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comentario = $_POST['comentario'] ?? '';
    $id_comentador = $_SESSION['id'];
    
    // ATENÇÃO: Se sua coluna de comentário não for 'comentario', mude aqui.
    $comando = "INSERT INTO `comentarios` (`id`, `comentario`, `id_produto`, `id_comentador`) 
                VALUES (NULL, '$comentario', '$id_produto', '$id_comentador')";

    $sth = $conexao->prepare($comando);
    $resultado = $sth->execute();

    if($resultado) {
       echo "Comentário salvo com sucesso!";
       echo "<br><a href='mostra.php'>Visualizar Produtos</a>";
    } else {
       echo "Erro ao salvar o comentário.";
    }
    exit();
}

$comando_produto = "SELECT nome FROM produtos WHERE id = $id_produto";
$resultado_produto = $conexao->query($comando_produto);
$produto = $resultado_produto->fetch(PDO::FETCH_ASSOC);
$nome_produto = $produto ? $produto['nome'] : 'Produto Desconhecido';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Comentar Produto</title>
</head>
<body>
    <h2>Comentar sobre: <?php echo htmlspecialchars($nome_produto); ?></h2>
    
    <form action="cadastro_comentario.php" method="POST">
        <input type="hidden" name="id_produto" value="<?php echo htmlspecialchars($id_produto); ?>">
        
        <label for="comentario">Seu Comentário:</label><br>
        <textarea name="comentario" rows="4" cols="50" required></textarea><br><br>

        <input type="submit" value="Salvar Comentário">
    </form>
    <br><a href='mostra.php'>Voltar para Produtos</a>
</body>
</html>