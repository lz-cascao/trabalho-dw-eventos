<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id = $_SESSION['idusuarios'];

$sql = "SELECT * FROM usuarios WHERE idusuarios = '$id'";
$resultado = mysqli_query($conexao, $sql);

$usuario = mysqli_fetch_assoc($resultado);

$sql = "SELECT * FROM eventos WHERE organizador_id = '$id'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    die("Você não pode excluir sua conta enquanto possuir eventos cadastrados.
    <br><a href='meu_perfil.php'>Voltar ao perfil</a>");
}

$sql = "DELETE FROM usuarios WHERE idusuarios = '$id'";

if (mysqli_query($conexao, $sql)) {

    if ($usuario['foto'] != "" && file_exists($usuario['foto'])) {
        unlink($usuario['foto']);
    }

    session_destroy();

    header("Location: login.php");
    exit;

} else {
    echo "Erro ao excluir conta: " . mysqli_error($conexao);
}
?>
