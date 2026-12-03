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
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-inicial">

    <header class="cabecalho-inicial">
        <div>
            <h1>Sistema de Eventos</h1>
            <p>Gerencie e acompanhe seus eventos em um só lugar.</p>
        </div>

        <a href="logout.php" class="botao botao-perigo">Sair</a>
    </header>

    <main class="painel-inicial">

        <section class="boas-vindas">
            <h2>
                Olá, <?php echo htmlspecialchars($_SESSION['nome']); ?>!
            </h2>

            <p>O que você gostaria de fazer hoje?</p>
        </section>

        <h3>Acesso rápido</h3>

        <div class="menu-cartoes">

            <a href="listar_eventos.php" class="menu-card">
                <span class="menu-icone">📅</span>
                <h3>Visualizar eventos</h3>
                <p>Confira os eventos cadastrados no sistema.</p>
            </a>

            <a href="cadastro_evento.php" class="menu-card">
                <span class="menu-icone">➕</span>
                <h3>Cadastrar evento</h3>
                <p>Crie e divulgue um novo evento.</p>
            </a>

            <a href="meu_perfil.php" class="menu-card">
                <span class="menu-icone">👤</span>
                <h3>Meu perfil</h3>
                <p>Visualize e atualize suas informações pessoais.</p>
            </a>

        </div>

    </main>

    <footer class="rodape-inicial">
        <p>Sistema de Eventos</p>
    </footer>

</body>

</html>