<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id = $_SESSION['idusuarios'];

$sql = "SELECT * FROM usuarios WHERE idusuarios = '$id'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    die("Usuário não encontrado.");
}

$usuario = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Editar meu perfil</h1>

    <form action="atualizar_perfil.php" method="POST" enctype="multipart/form-data">

        <label>Nome:</label>
        <br>
        <input type="text" name="nome"
        value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>

        <br><br>

        <label>E-mail:</label>
        <br>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

        <br><br>

        <label>Nova senha:</label>
        <br>
        <input type="password" name="senha"
        placeholder="Digite uma nova senha">

        <br><br>

        <label>Foto atual:</label>
        <br>

        <?php if ($usuario['foto'] != "") { ?>
            <img src="<?php echo htmlspecialchars($usuario['foto']); ?>"
            width="150" alt="Foto atual">
        <?php } else { ?>
            <p>Nenhuma foto cadastrada.</p>
        <?php } ?>

        <br><br>

        <label>Alterar foto:</label>
        <br>
        <input type="file" name="foto"
        accept="image/jpeg,image/png,image/webp">

        <br>
        <small>JPG, PNG ou WEBP. Máximo de 2 MB.</small>

        <br><br>

        <button type="submit">Salvar alterações</button>

    </form>

    <br>
    <a href="meu_perfil.php">Cancelar</a>

</body>

</html>
