<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Eventos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-formulario">

    <h1>Login</h1>

    <form action="verificar_login.php" method="POST">

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <br><br>

        <button type="submit">Entrar</button>

    </form>

    <br>
    <a href="cadastro_usuario.php">Ainda não tem uma conta? Cadastre-se</a>

</body>

</html>