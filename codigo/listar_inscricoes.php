<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id_usuario = $_SESSION['idusuarios'];
$id_evento = $_GET['id'];

if (!is_numeric($id_evento)) {
    die("Evento inválido.");
}

$sql = "SELECT * FROM eventos WHERE ideventos = '$id_evento' AND organizador_id = '$id_usuario'";

$resultado = mysqli_query($conexao, $sql);

if (!$resultado || mysqli_num_rows($resultado) == 0) {
    die("Evento não encontrado ou você não tem permissão para visualizar as inscrições.");
}

$evento = mysqli_fetch_assoc($resultado);

$sql = "SELECT inscricoes.data_inscricao, usuarios.idusuarios,
        usuarios.nome, usuarios.email, usuarios.foto
        FROM inscricoes
        INNER JOIN usuarios
        ON inscricoes.usuario_id = usuarios.idusuarios
        WHERE inscricoes.evento_id = '$id_evento'
        ORDER BY inscricoes.data_inscricao ASC";

$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    die("Erro ao buscar inscrições: " . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrições do Evento</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Inscrições do Evento</h1>

    <div class="card">

        <h2><?php echo htmlspecialchars($evento['titulo']); ?></h2>

        <?php if ($evento['banner'] != "") { ?>

            <img
                src="<?php echo htmlspecialchars($evento['banner']); ?>"
                alt="Banner do evento"
                class="banner-evento">

        <?php } ?>

        <p>
            <strong>Data:</strong>
            <?php echo date("d/m/Y H:i", strtotime($evento['data_evento'])); ?>
        </p>

        <p>
            <strong>Local:</strong>
            <?php echo htmlspecialchars($evento['local']); ?>
        </p>

    </div>

    <h2>Participantes inscritos</h2>

    <?php if (mysqli_num_rows($resultado) > 0) { ?>

        <div class="lista-eventos">

            <?php while ($inscricao = mysqli_fetch_assoc($resultado)) { ?>

                <div class="card">

                    <?php if ($inscricao['foto'] != "") { ?>

                        <img src="<?php echo htmlspecialchars($inscricao['foto']); ?>" alt="Foto do participante" width="100">

                    <?php } else { ?>

                        <p>Participante sem foto de perfil.</p>

                    <?php } ?>

                    <p>
                        <strong>Nome:</strong>
                        <?php echo htmlspecialchars($inscricao['nome']); ?>
                    </p>

                    <p>
                        <strong>E-mail:</strong>
                        <?php echo htmlspecialchars($inscricao['email']); ?>
                    </p>

                    <p>
                        <strong>Data da inscrição:</strong>
                        <?php echo date("d/m/Y H:i", strtotime($inscricao['data_inscricao'])); ?>
                    </p>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="card">
            <p>Ainda não existem participantes inscritos neste evento.</p>
        </div>

    <?php } ?>

    <br>

    <a href="listar_eventos.php" class="botao botao-secundario">Voltar aos eventos </a>

</body>

</html>
