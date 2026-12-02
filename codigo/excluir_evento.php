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
    die("Evento não encontrado ou você não tem permissão para excluí-lo.");
}

$sql = "DELETE FROM inscricoes WHERE evento_id = '$id'";

if (!mysqli_query($conexao, $sql)) {
    die("Erro ao excluir inscrições: " . mysqli_error($conexao));
}

// Buscar banner do evento
$evento = mysqli_fetch_assoc($resultado);
$banner = $evento['banner'];

// Excluir evento
$sql = "DELETE FROM eventos
        WHERE ideventos = '$id'
        AND organizador_id = '$id_usuario'";

if (mysqli_query($conexao, $sql)) {

    if ($banner != "" && file_exists($banner)) {
        unlink($banner);
    }

    header("Location: listar_eventos.php");
    exit;

} else {
    echo "Erro ao excluir evento: " . mysqli_error($conexao);
}
?>
