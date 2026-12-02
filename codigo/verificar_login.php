<?php
session_start();

include("conexao.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {

    $usuario = mysqli_fetch_assoc($resultado);

    if ($senha == $usuario['senha']) {

        $_SESSION['idusuarios'] = $usuario['idusuarios'];
        $_SESSION['nome'] = $usuario['nome'];

        header("Location: index.php");
        exit;

    } else {
        echo "Senha incorreta!";
    }

} else {
    echo "Usuário não encontrado!";
}
?>
