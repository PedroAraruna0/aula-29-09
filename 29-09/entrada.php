<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form action="recebe_entrada.php" method="POST">
        <label for="email">E-mail:</label>
        <input type="email" name="email" required><br><br>
        <label for="senha">Senha:</label>
        <input type="password" name="senha" required><br><br>
        <input type="submit" value="Entrar">
    </form>
    <br>
    <a href="recebe_usuario.php">Cadastre-se</a>
</body>
</html>