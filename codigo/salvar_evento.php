<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$titulo = trim($_POST['titulo']);
$descricao = trim($_POST['descricao']);
$data_evento = $_POST['data_evento'];
$local = trim($_POST['local']);
$organizador_id = $_SESSION['idusuarios'];

if ($titulo == "" || $data_evento == "" || $local == "") {
    die("Preencha todos os campos obrigatórios.");
}

$recursos = "";

if (isset($_POST['recursos'])) {
    $recursos = implode(", ", $_POST['recursos']);
}

$banner = "";

if (isset($_FILES['banner']) && $_FILES['banner']['error'] != 4) {

    if ($_FILES['banner']['error'] != 0) {
        die("Erro ao enviar o banner.");
    }

    $limite = 2 * 1024 * 1024;

    if ($_FILES['banner']['size'] > $limite) {
        die("O banner não pode ultrapassar 2 MB.");
    }

    $temporario = $_FILES['banner']['tmp_name'];
    $imagem = getimagesize($temporario);

    if ($imagem === false) {
        die("O arquivo enviado não é uma imagem válida.");
    }

    $tipos_permitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($tipos_permitidos[$imagem['mime']])) {
        die("Formato de imagem não permitido.");
    }

    $extensao = $tipos_permitidos[$imagem['mime']];
    $novo_nome = uniqid() . "." . $extensao;

    $banner = "uploads/" . $novo_nome;

    if (!move_uploaded_file($temporario, $banner)) {
        die("Erro ao salvar o banner.");
    }
}

// Preparar dados para o SQL
$titulo = mysqli_real_escape_string($conexao, $titulo);
$descricao = mysqli_real_escape_string($conexao, $descricao);
$data_evento = mysqli_real_escape_string($conexao, $data_evento);
$local = mysqli_real_escape_string($conexao, $local);
$banner = mysqli_real_escape_string($conexao, $banner);
$recursos = mysqli_real_escape_string($conexao, $recursos);

// Inserir evento
$sql = "INSERT INTO eventos (titulo, descricao, data_evento, local, banner, recursos, organizador_id) VALUES ('$titulo', '$descricao', '$data_evento', '$local', '$banner', '$recursos', '$organizador_id')";

if (mysqli_query($conexao, $sql)) {
    header("Location: listar_eventos.php");
    exit;
} else {

    if ($banner != "" && file_exists($banner)) {
        unlink($banner);
    }

    echo "Erro ao cadastrar evento: " . mysqli_error($conexao);
}
?>
