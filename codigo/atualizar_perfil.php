<?php
session_start();

if (!isset($_SESSION['idusuarios'])) {
    header("Location: login.php");
    exit;
}

require_once "conexao.php";

$id = $_SESSION['idusuarios'];

$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$senha = $_POST['senha'];

if ($nome == "" || $email == "") {
    die("Preencha todos os campos obrigatórios.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido.");
}

$email = mysqli_real_escape_string($conexao, $email);

$sql = "SELECT * FROM usuarios WHERE email = '$email' AND idusuarios != '$id'";

$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    die("Este e-mail já está sendo utilizado por outra conta.
    <br><a href='editar_perfil.php'>Voltar</a>");
}

$sql = "SELECT foto FROM usuarios WHERE idusuarios = '$id'";
$resultado = mysqli_query($conexao, $sql);
$usuario = mysqli_fetch_assoc($resultado);

$foto_antiga = $usuario['foto'];
$foto = $foto_antiga;
$caminho_novo = "";

if (isset($_FILES['foto']) && $_FILES['foto']['error'] != 4) {

    if ($_FILES['foto']['error'] != 0) {
        die("Erro ao enviar a foto.");
    }

    $limite = 2 * 1024 * 1024;

    if ($_FILES['foto']['size'] > $limite) {
        die("A foto não pode ultrapassar 2 MB.");
    }

    $temporario = $_FILES['foto']['tmp_name'];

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

    $caminho_novo = "uploads/" . $novo_nome;

    if (!move_uploaded_file($temporario, $caminho_novo)) {
        die("Erro ao salvar a nova foto.");
    }

    $foto = $caminho_novo;
}

$nome = mysqli_real_escape_string($conexao, $nome);
$senha = mysqli_real_escape_string($conexao, $senha);
$foto = mysqli_real_escape_string($conexao, $foto);

if ($senha != "") {

    $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', senha = '$senha', foto = '$foto' WHERE idusuarios = '$id'";

} else {

    $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', foto = '$foto' WHERE idusuarios = '$id'";
}

if (mysqli_query($conexao, $sql)) {

    if ($caminho_novo != "" && $foto_antiga != "" && file_exists($foto_antiga)) {
        unlink($foto_antiga);
    }

    $_SESSION['nome'] = $nome;

    header("Location: meu_perfil.php");
    exit;

} else {

    if ($caminho_novo != "" && file_exists($caminho_novo)) {
        unlink($caminho_novo);
    }

    echo "Erro ao atualizar perfil: " . mysqli_error($conexao);
}
?>
