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
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-perfil">

    <h1>Meu Perfil</h1>

    <div class="perfil-card">

        <div class="perfil-cabecalho">

            <?php if ($usuario['foto'] != "") { ?>

                <img
                    src="<?php echo htmlspecialchars($usuario['foto']); ?>"
                    alt="Foto de perfil"
                    class="foto-perfil">

            <?php } else { ?>

                <div class="foto-sem-perfil">
                    Sem foto
                </div>

            <?php } ?>

            <h2><?php echo htmlspecialchars($usuario['nome']); ?></h2>

            <p><?php echo htmlspecialchars($usuario['email']); ?></p>

        </div>

        <hr>

        <div class="perfil-informacoes">

            <p>
                <strong>Nome:</strong><br>
                <?php echo htmlspecialchars($usuario['nome']); ?>
            </p>

            <p>
                <strong>E-mail:</strong><br>
                <?php echo htmlspecialchars($usuario['email']); ?>
            </p>

        </div>

        <div class="perfil-acoes">

            <a href="editar_perfil.php" class="botao"> Editar meu perfil </a>
            <a href="excluir_perfil.php" class="botao botao-perigo" onclick="return confirm('Tem certeza que deseja excluir sua conta?')"> Excluir minha conta </a>
            <a href="index.php" class="botao botao-secundario"> Voltar ao início </a>

        </div>

    </div>

</body>

</html>