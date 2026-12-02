<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id = $_POST['id'];
$id_usuario = $_SESSION['idusuarios'];

$titulo = trim($_POST['titulo']);
$descricao = trim($_POST['descricao']);
$data_evento = $_POST['data_evento'];
$local = trim($_POST['local']);

if ($titulo == "" || $data_evento == "" || $local == "") {
    die("Preencha todos os campos obrigatórios.");
}

$sql = "SELECT * FROM eventos
        WHERE ideventos = '$id'
        AND organizador_id = '$id_usuario'";

$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    die("Evento não encontrado ou você não tem permissão para editá-lo.");
}

$evento = mysqli_fetch_assoc($resultado);

$recursos = "";

if (isset($_POST['recursos'])) {
    $recursos = implode(", ", $_POST['recursos']);
}

$banner = $evento['banner'];
$banner_novo = "";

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

    $banner_novo = "uploads/" . $novo_nome;

    if (!move_uploaded_file($temporario, $banner_novo)) {
        die("Erro ao salvar o novo banner.");
    }

    $banner = $banner_novo;
}

// Preparar dados para o SQL
$titulo = mysqli_real_escape_string($conexao, $titulo);
$descricao = mysqli_real_escape_string($conexao, $descricao);
$data_evento = mysqli_real_escape_string($conexao, $data_evento);
$local = mysqli_real_escape_string($conexao, $local);
$recursos = mysqli_real_escape_string($conexao, $recursos);
$banner = mysqli_real_escape_string($conexao, $banner);

// Atualizar evento
$sql = "UPDATE eventos SET titulo = '$titulo', descricao = '$descricao', data_evento = '$data_evento', local = '$local', banner = '$banner', recursos = '$recursos' 
        WHERE ideventos = '$id' AND organizador_id = '$id_usuario'";

if (mysqli_query($conexao, $sql)) {

    if ($banner_novo != "" &&
        $evento['banner'] != "" &&
        file_exists($evento['banner'])) {

        unlink($evento['banner']);
    }

    header("Location: listar_eventos.php");
    exit;

} else {

    if ($banner_novo != "" && file_exists($banner_novo)) {
        unlink($banner_novo);
    }

    echo "Erro ao atualizar evento: " . mysqli_error($conexao);
}
?>
