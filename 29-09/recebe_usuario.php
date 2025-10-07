<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
</head>
<body>
    <h2>Cadastre-se</h2>
    <form action="salva_usuario.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" required><br><br>
        <label for="email">E-mail:</label>
        <input type="email" name="email" required><br><br>
        <label for="senha">Senha:</label>
        <input type="password" name="senha" required><br><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>