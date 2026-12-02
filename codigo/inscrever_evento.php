<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id_usuario = $_SESSION['idusuarios'];
$id_evento = $_GET['id'];

if (!is_numeric($id_evento)) {
    die("Evento inválido.");
}

$sql = "SELECT * FROM eventos WHERE ideventos = '$id_evento'";

$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    die("Evento não encontrado.");
}

$evento = mysqli_fetch_assoc($resultado);

if ($evento['organizador_id'] == $id_usuario) {
    die("Você é o organizador deste evento.");
}

$sql = "SELECT * FROM inscricoes WHERE usuario_id = '$id_usuario' AND evento_id = '$id_evento'";

$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    die("Você já está inscrito neste evento.");
}

$sql = "INSERT INTO inscricoes (usuario_id, evento_id) VALUES ('$id_usuario', '$id_evento')";

if (mysqli_query($conexao, $sql)) {
    header("Location: listar_eventos.php");
    exit;
} else {
    echo "Erro ao realizar inscrição: " . mysqli_error($conexao);
}
?>
