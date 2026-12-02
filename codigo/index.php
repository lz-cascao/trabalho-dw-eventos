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
    <title>Sistema de Eventos</title>
</head>

<body>

    <h1>Sistema de Eventos</h1>

    <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h2>

    <hr>

    <h3>Menu</h3>

    <ul>
        <li><a href="meu_perfil.php">Meu perfil</a></li>
        <li><a href="listar_eventos.php">Visualizar eventos</a></li>
        <li><a href="cadastro_evento.php">Cadastrar evento</a></li>
        <li><a href="logout.php">Sair</a></li>
    </ul>

</body>

</html>