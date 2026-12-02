<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id_usuario = $_SESSION['idusuarios'];


$pesquisa = "";

if (isset($_GET['pesquisa'])) {
    $pesquisa = trim($_GET['pesquisa']);
}

$pesquisa_sql = mysqli_real_escape_string($conexao, $pesquisa);

$sql = "SELECT eventos.*, usuarios.nome AS nome_organizador,
        (SELECT COUNT(*) FROM inscricoes WHERE inscricoes.evento_id = eventos.ideventos
        AND inscricoes.usuario_id = '$id_usuario') AS inscrito
        FROM eventos INNER JOIN usuarios ON eventos.organizador_id = usuarios.idusuarios
        WHERE eventos.titulo LIKE '%$pesquisa_sql%' OR eventos.local LIKE '%$pesquisa_sql%'
        ORDER BY eventos.data_evento ASC";

$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    die("Erro ao buscar eventos: " . mysqli_error($conexao));
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos</title>
</head>

<body>

    <h1>Eventos cadastrados</h1>

    <form method="GET" action="listar_eventos.php">
        <input type="text" name="pesquisa" placeholder="Pesquisar por título ou local..." value="<?php echo isset($_GET['pesquisa']) ? htmlspecialchars($_GET['pesquisa']) : ''; ?>">

        <button type="submit">Pesquisar</button>

        <a href="listar_eventos.php">Limpar pesquisa</a>
    </form>

    <br>

    <a href="cadastro_evento.php">Cadastrar novo evento</a>
    <br><br>

    <?php if (mysqli_num_rows($resultado) > 0) { ?>

        <?php while ($evento = mysqli_fetch_assoc($resultado)) { ?>

            <hr>

            <h2><?php echo htmlspecialchars($evento['titulo']); ?></h2>

            <?php if ($evento['banner'] != "") { ?>
                <img
                    src="<?php echo htmlspecialchars($evento['banner']); ?>"
                    alt="Banner do evento"
                    width="300">
            <?php } ?>

            <p>
                <strong>Descrição:</strong>
                <?php echo nl2br(htmlspecialchars($evento['descricao'])); ?>
            </p>

            <p>
                <strong>Data:</strong>
                <?php echo date("d/m/Y H:i", strtotime($evento['data_evento'])); ?>
            </p>

            <p>
                <strong>Local:</strong>
                <?php echo htmlspecialchars($evento['local']); ?>
            </p>

            <p>
                <strong>Organizador:</strong>
                <?php echo htmlspecialchars($evento['nome_organizador']); ?>
            </p>

            <p>
                <strong>Recursos:</strong>
                <?php echo htmlspecialchars($evento['recursos']); ?>
            </p>

            <?php if ($evento['organizador_id'] == $id_usuario) { ?>

                <a href="editar_evento.php?id=<?php echo $evento['ideventos']; ?>">Editar evento</a>
                <br>

                <a href="excluir_evento.php?id=<?php echo $evento['ideventos']; ?>" onclick="return confirm('Tem certeza que deseja excluir este evento?');">Excluir evento</a>

                <br>

                <a href="listar_inscricoes.php?id=<?php echo $evento['ideventos']; ?>">Inscrições</a>
            <?php } elseif ($evento['inscrito'] == 0) { ?>

                <a href="inscrever_evento.php?id=<?php echo $evento['ideventos']; ?>">Inscrever-se</a>

            <?php } else { ?>

                <p>Você já está inscrito neste evento.</p>

            <?php } ?>

        <?php } ?>

    <?php } else { ?>

        <p>Nenhum evento cadastrado até o momento.</p>

    <?php } ?>

    <hr>

    <a href="index.php">Voltar ao início</a>

</body>

</html>