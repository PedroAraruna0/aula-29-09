<?php
$servername = 'localhost';
$banco = 'opina';
$username = 'root';
$password = '';

try {
    $conexao = new PDO("mysql:host=$servername;dbname=$banco;charset=utf8", $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erro de conexão: " . $e->getMessage();
    exit();
}
?>