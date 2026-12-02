<?php
require_once "conexao.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "UPDATE usuarios SET nome = '$nome', email = '$email', senha = '$senha' WHERE idusuarios = '$id'";

mysqli_query($conexao, $sql);

header("Location: listar_usuarios.php");
?>
