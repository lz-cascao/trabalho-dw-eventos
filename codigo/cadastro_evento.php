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
</head>
<body>

    <h1>Cadastrar Evento</h1>

    <form action="salvar_evento.php" method="POST" enctype="multipart/form-data">

        <label>Título:</label><br>
        <input type="text" name="titulo" maxlength="150" required>
        <br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao"></textarea>
        <br><br>

        <label>Data e horário:</label><br>
        <input type="datetime-local" name="data_evento" required>
        <br><br>

        <label>Local:</label><br>
        <input type="text" name="local" maxlength="150" required>
        <br><br>

        <label>Banner do evento:</label><br>
        <input type="file" name="banner" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG ou WEBP. Máximo de 2 MB.</small>
        <br><br>

        <label>Recursos necessários:</label><br>

        <input type="checkbox" name="recursos[]" value="Projetor">
        Projetor<br>

        <input type="checkbox" name="recursos[]" value="Computadores">
        Computadores<br>

        <input type="checkbox" name="recursos[]" value="Microfone">
        Microfone<br>

        <input type="checkbox" name="recursos[]" value="Internet">
        Internet<br>

        <input type="checkbox" name="recursos[]" value="Caixa de som">
        Caixa de som<br>

        <input type="checkbox" name="recursos[]" value="Outros">
        Outros<br><br>

        <button type="submit">Cadastrar evento</button>

    </form>

    <br>
    <a href="listar_eventos.php">Voltar aos eventos</a>

</body>
</html>
