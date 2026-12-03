<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Evento</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Cadastrar novo evento</h1>

    <form action="salvar_evento.php" method="POST" enctype="multipart/form-data">

        <h2>Informações do evento</h2>

        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" maxlength="150" required>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao" placeholder="Descreva o evento..."></textarea>

        <label for="data_evento">Data e horário:</label>
        <input type="datetime-local" id="data_evento" name="data_evento" required>

        <label for="local">Local:</label>
        <input type="text" id="local" name="local" maxlength="150" required>

        <hr>

        <h2>Banner do evento</h2>

        <label for="banner">Selecione uma imagem:</label>
        <input
            type="file"
            id="banner"
            name="banner"
            accept="image/jpeg,image/png,image/webp">

        <small>Formatos aceitos: JPG, PNG e WEBP. Tamanho máximo: 2 MB.</small>

        <hr>

        <h2>Recursos necessários</h2>

        <p>Selecione os recursos necessários para a realização do evento:</p>

        <div class="recursos-lista">

            <label>
                <input type="checkbox" name="recursos[]" value="Projetor">
                Projetor
            </label>

            <label>
                <input type="checkbox" name="recursos[]" value="Computadores">
                Computadores
            </label>

            <label>
                <input type="checkbox" name="recursos[]" value="Microfone">
                Microfone
            </label>

            <label>
                <input type="checkbox" name="recursos[]" value="Internet">
                Internet
            </label>

            <label>
                <input type="checkbox" name="recursos[]" value="Caixa de som">
                Caixa de som
            </label>

            <label>
                <input type="checkbox" name="recursos[]" value="Outros">
                Outros
            </label>

        </div>

        <br>

        <button type="submit">Cadastrar evento</button>

        <a href="listar_eventos.php" class="botao botao-secundario">
            Cancelar
        </a>

    </form>

</body>

</html>
