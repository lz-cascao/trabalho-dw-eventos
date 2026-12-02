<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE idusuarios = '$id'";
$resultado = mysqli_query($conexao, $sql);

$usuario = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>

    <h1>Editar Usuário</h1>

    <form action="atualizar_usuario.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $usuario['idusuarios']; ?>">

        <label>Nome:</label>
        <input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required>

        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required>

        <br><br>

        <label>Senha:</label>
        <input type="text" name="senha" value="<?php echo $usuario['senha']; ?>" required>

        <br><br>

        <button type="submit">Salvar alterações</button>

    </form>

    <br>
    <a href="listar_usuarios.php">Voltar</a>

</body>
</html>
