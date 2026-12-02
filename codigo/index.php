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
    <title>Sistema de Eventos</title>
</head>
<body>

    <h1>Sistema de Eventos</h1>

    <h2>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</h2>

    <hr>

    <h3>Menu</h3>

    <ul>
        <li><a href="listar_usuarios.php">Usuários</a></li>
        <li><a href="listar_eventos.php">Eventos</a></li>
        <li><a href="listar_inscricoes.php">Inscrições</a></li>
        <li><a href="logout.php">Sair</a></li>
    </ul>

</body>
</html>
