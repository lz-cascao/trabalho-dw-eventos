<?php
require_once "conexao.php";

$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Usuários cadastrados</title>
</head>
<body>

    <h1>Usuários cadastrados</h1>

    <a href="cadastro_usuario.php">Cadastrar novo usuário</a>

    <br><br>

    <table border="1" cellpadding="8">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Ações</th>
        </tr>

        <?php while ($usuario = mysqli_fetch_assoc($resultado)) { ?>

            <tr>
                <td><?php echo $usuario['idusuarios']; ?></td>
                <td><?php echo $usuario['nome']; ?></td>
                <td><?php echo $usuario['email']; ?></td>

                <td>
                    <a href="editar_usuario.php?id=<?php echo $usuario['idusuarios']; ?>">Editar</a>
                    <a href="excluir_usuario.php?id=<?php echo $usuario['idusuarios']; ?>" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</a>
                </td>
            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="index.php">Voltar</a>

</body>
</html>
