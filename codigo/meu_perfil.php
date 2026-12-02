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
    <title>Meu Perfil</title>
</head>

<body>

    <h1>Meu Perfil</h1>

    <?php if ($usuario['foto'] != "") { ?>
        <img src="<?php echo htmlspecialchars($usuario['foto']); ?>"
            alt="Foto de perfil"
            width="150">
    <?php } else { ?>
        <p>Você ainda não possui uma foto de perfil.</p>
    <?php } ?>

    <p>
        <strong>Nome:</strong>
        <?php echo htmlspecialchars($usuario['nome']); ?>
    </p>

    <p>
        <strong>E-mail:</strong>
        <?php echo htmlspecialchars($usuario['email']); ?>
    </p>

    <br>

    <a href="editar_perfil.php">Editar meu perfil</a>
    <br><br>
    <a href="excluir_perfil.php" onclick="return confirm('Tem certeza que deseja excluir sua conta?')"> Excluir minha conta </a>

    <br><br>

    <a href="index.php">Voltar ao início</a>

</body>

</html>