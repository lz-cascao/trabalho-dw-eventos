<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id = $_GET['id'];
$id_usuario = $_SESSION['idusuarios'];

$sql = "SELECT * FROM eventos
        WHERE ideventos = '$id'
        AND organizador_id = '$id_usuario'";

$resultado = mysqli_query($conexao, $sql);

if (!$resultado || mysqli_num_rows($resultado) == 0) {
    die("Evento não encontrado ou você não tem permissão para editá-lo.");
}

$evento = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Evento</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Editar Evento</h1>

    <form action="atualizar_evento.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id"
            value="<?php echo $evento['ideventos']; ?>">

        <h2>Informações do evento</h2>

        <label for="titulo">Título:</label>
        <input
            type="text"
            id="titulo"
            name="titulo"
            value="<?php echo htmlspecialchars($evento['titulo']); ?>"
            maxlength="150"
            required>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($evento['descricao']); ?></textarea>

        <label for="data_evento">Data e horário:</label>
        <input
            type="datetime-local"
            id="data_evento"
            name="data_evento"
            value="<?php echo date('Y-m-d\TH:i', strtotime($evento['data_evento'])); ?>"
            required>

        <label for="local">Local:</label>
        <input
            type="text"
            id="local"
            name="local"
            value="<?php echo htmlspecialchars($evento['local']); ?>"
            maxlength="150"
            required>

        <hr>

        <h2>Banner do evento</h2>

        <label>Banner atual:</label>

        <?php if ($evento['banner'] != "") { ?>

            <img
                src="<?php echo htmlspecialchars($evento['banner']); ?>"
                alt="Banner atual"
                class="banner-evento">

        <?php } else { ?>

            <p>Este evento não possui banner.</p>

        <?php } ?>

        <br>

        <label for="banner">Alterar banner:</label>
        <input
            type="file"
            id="banner"
            name="banner"
            accept="image/jpeg,image/png,image/webp">

        <small>Formatos aceitos: JPG, PNG e WEBP. Máximo de 2 MB.</small>

        <hr>

        <h2>Recursos necessários</h2>

        <p>Selecione os recursos necessários para o evento:</p>

        <?php
        $recursos_atuais = explode(", ", $evento['recursos']);

        $opcoes = [
            "Projetor",
            "Computadores",
            "Microfone",
            "Internet",
            "Caixa de som",
            "Outros"
        ];
        ?>

        <div class="recursos-lista">

            <?php foreach ($opcoes as $opcao) { ?>

                <label>
                    <input
                        type="checkbox"
                        name="recursos[]"
                        value="<?php echo htmlspecialchars($opcao); ?>"
                        <?php if (in_array($opcao, $recursos_atuais)) echo "checked"; ?>>

                    <?php echo htmlspecialchars($opcao); ?>
                </label>

            <?php } ?>

        </div>

        <br>

        <button type="submit">Salvar alterações</button>

        <a href="listar_eventos.php" class="botao botao-secundario">
            Cancelar
        </a>

    </form>

</body>

</html>