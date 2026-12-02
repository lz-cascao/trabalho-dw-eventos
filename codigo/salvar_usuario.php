<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$foto = "";

$sql = "INSERT INTO usuarios (nome, email, senha, foto) VALUES ('$nome', '$email', '$senha', '$foto')";

mysqli_query($conexao, $sql);

header("Location: listar_usuarios.php");
?>
