<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-formulario">

    <h1>Criar uma conta</h1>

    <form action="salvar_usuario.php" method="POST" enctype="multipart/form-data">

        <label>Nome:</label>
        <br>
        <input type="text" name="nome" required>

        <br><br>

        <label>E-mail:</label>
        <br>
        <input type="email" name="email" required>

        <br><br>

        <label>Senha:</label>
        <br>
        <input type="password" name="senha" required>

        <br><br>

        <label>Foto de perfil:</label>
        <br>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
        <small>Formatos aceitos: JPG, PNG e WEBP. Tamanho máximo: 2 MB.</small>

        <br><br>

        <button type="submit">Criar conta</button>

    </form>

    <br>
    <a href="login.php">Já possui uma conta? Faça login</a>

</body>

</html>