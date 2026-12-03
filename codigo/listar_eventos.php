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
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Eventos cadastrados</h1>

    <form method="GET" action="listar_eventos.php">

        <label>Pesquisar eventos:</label>

        <input type="text" name="pesquisa" placeholder="Pesquisar por título ou local..." value="<?php echo htmlspecialchars($pesquisa); ?>">
        <button type="submit">Pesquisar</button>
        <a href="listar_eventos.php" class="botao botao-secundario">Limpar pesquisa</a>

    </form>

    <a href="cadastro_evento.php" class="botao">Cadastrar novo evento</a>

    <br><br>

    <div class="lista-eventos">

        <?php if (mysqli_num_rows($resultado) > 0) { ?>

            <?php while ($evento = mysqli_fetch_assoc($resultado)) { ?>

                <div class="card">

                    <h2><?php echo htmlspecialchars($evento['titulo']); ?></h2>

                    <?php if ($evento['banner'] != "") { ?>

                        <img src="<?php echo htmlspecialchars($evento['banner']); ?>" alt="Banner do evento" class="banner-evento">

                    <?php } ?>

                    <p>
                        <strong>Descrição:</strong><br>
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

                    <hr>

                    <?php if ($evento['organizador_id'] == $id_usuario) { ?>

                        <a href="editar_evento.php?id=<?php echo $evento['ideventos']; ?>" class="botao"> Editar evento </a>

                        <a href="excluir_evento.php?id=<?php echo $evento['ideventos']; ?>" class="botao botao-perigo" onclick="return confirm('Tem certeza que deseja excluir este evento?');"> Excluir evento </a>

                        <a href="listar_inscricoes.php?id=<?php echo $evento['ideventos']; ?>" class="botao botao-secundario"> Inscrições </a>

                    <?php } elseif ($evento['inscrito'] == 0) { ?>

                        <a href="inscrever_evento.php?id=<?php echo $evento['ideventos']; ?>" class="botao"> Inscrever-se </a>

                    <?php } else { ?>

                        <p><strong>Você já está inscrito neste evento.</strong></p>

                    <?php } ?>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="card">
                <p>Nenhum evento encontrado.</p>
            </div>

        <?php } ?>

    </div>

    <br>

    <a href="index.php" class="botao botao-secundario">Voltar ao início</a>

</body>

</html>
