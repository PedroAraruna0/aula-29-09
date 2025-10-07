<?php
session_start();
include __DIR__ . '/conexao.php';

if (!isset($_SESSION['id'])) {
    echo "Você precisa estar logado para ver os produtos.";
    echo "<br><a href='entrada.php'>Login</a>";
    exit();
}

echo "<h2>Produtos Cadastrados</h2>";
echo "Bem vindo(a), {$_SESSION['nome']}! | <a href='cadastro_produto.php'>Novo Produto</a> | <a href='sair.php'>Sair</a>";
echo "<hr>";

$comando = "SELECT p.id, p.nome AS nome_produto, u.nome AS nome_criador 
            FROM produtos p 
            JOIN usuarios u ON p.id_criador = u.id";

$resultado = $conexao->query($comando);
$produtos = $resultado->fetchAll(PDO::FETCH_ASSOC);

if ($produtos) {
    foreach ($produtos as $produto) {
        echo "<h3>Produto ID {$produto['id']}: {$produto['nome_produto']}</h3>";
        
        $comando_comentarios = "SELECT c.comentario AS comentario_texto, u.nome AS nome_comentador 
                                FROM comentarios c 
                                JOIN usuarios u ON c.id_comentador = u.id
                                WHERE c.id_produtos = {$produto['id']}
                                ORDER BY c.id DESC";
                                
        $resultado_comentarios = $conexao->query($comando_comentarios);
        $comentarios = $resultado_comentarios->fetchAll(PDO::FETCH_ASSOC);

        echo "<h4>Comentários:</h4>";
        if ($comentarios) {
            echo "<ul>";
            foreach ($comentarios as $comentario) {
                echo "<li>Comentário de {$comentario['nome_comentador']}: {$comentario['comentario_texto']}</li>";
            }
            echo "</ul>";
        } else {
            echo "Nenhum comentário ainda.";
        }
        
        // Link crucial que envia o ID via GET
        echo "<p><a href='cadastro_comentario.php?id_produtos={$produto['id']}'>Comentar sobre este produto</a></p>";
        echo "<hr>";
    }
} else {
    echo "Nenhum produto cadastrado.";
}
?>