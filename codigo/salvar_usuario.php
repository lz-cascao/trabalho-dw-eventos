<?php
require_once "conexao.php";

$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$senha = $_POST['senha'];

if ($nome == "" || $email == "" || $senha == "") {
    die("Preencha todos os campos obrigatórios.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido.");
}

$email = mysqli_real_escape_string($conexao, $email);

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    die("Este e-mail já está cadastrado.
    <br><a href='cadastro_usuario.php'>Voltar</a>");
}

$foto = "";
$caminho = "";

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

    $caminho = "uploads/" . $novo_nome;

    if (!move_uploaded_file($temporario, $caminho)) {
        die("Erro ao salvar a foto.");
    }

    $foto = $caminho;
}

$nome = mysqli_real_escape_string($conexao, $nome);
$senha = mysqli_real_escape_string($conexao, $senha);
$foto = mysqli_real_escape_string($conexao, $foto);

$sql = "INSERT INTO usuarios (nome, email, senha, foto) VALUES ('$nome', '$email', '$senha', '$foto')";

if (mysqli_query($conexao, $sql)) {
    header("Location: login.php");
    exit;
} else {

    if ($caminho != "" && file_exists($caminho)) {
        unlink($caminho);
    }

    echo "Erro ao cadastrar usuário: " . mysqli_error($conexao);
}
?>
