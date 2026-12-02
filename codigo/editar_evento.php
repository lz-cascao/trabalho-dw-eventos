<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id = $_GET['id'];
$id_usuario = $_SESSION['idusuarios'];

$sql = "SELECT * FROM eventos WHERE ideventos = '$id' AND organizador_id = '$id_usuario'";

$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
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
</head>
<body>

    <h1>Editar Evento</h1>

    <form action="atualizar_evento.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?php echo $evento['ideventos']; ?>">

        <label>Título:</label><br>
        <input type="text" name="titulo"
        value="<?php echo htmlspecialchars($evento['titulo']); ?>"
        maxlength="150" required>
        <br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao"><?php echo htmlspecialchars($evento['descricao']); ?></textarea>
        <br><br>

        <label>Data e horário:</label><br>
        <input type="datetime-local" name="data_evento"
        value="<?php echo date('Y-m-d\TH:i', strtotime($evento['data_evento'])); ?>"
        required>
        <br><br>

        <label>Local:</label><br>
        <input type="text" name="local"
        value="<?php echo htmlspecialchars($evento['local']); ?>"
        maxlength="150" required>
        <br><br>

        <label>Banner atual:</label><br>

        <?php if ($evento['banner'] != "") { ?>
            <img src="<?php echo htmlspecialchars($evento['banner']); ?>"
            alt="Banner atual" width="250">
        <?php } else { ?>
            <p>Este evento não possui banner.</p>
        <?php } ?>

        <br><br>

        <label>Alterar banner:</label><br>
        <input type="file" name="banner" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG ou WEBP. Máximo de 2 MB.</small>
        <br><br>

        <label>Recursos necessários:</label><br>

        <?php
        $recursos_atuais = explode(", ", $evento['recursos']);

        $opcoes = [ "Projetor", "Computadores", "Microfone", "Internet", "Caixa de som", "Outros" ];

        foreach ($opcoes as $opcao) {
        ?>

            <input type="checkbox" name="recursos[]"
            value="<?php echo $opcao; ?>"
            <?php if (in_array($opcao, $recursos_atuais)) echo "checked"; ?>>

            <?php echo $opcao; ?><br>

        <?php } ?>

        <br>

        <button type="submit">Salvar alterações</button>

    </form>

    <br>
    <a href="listar_eventos.php">Cancelar</a>

</body>
</html>
