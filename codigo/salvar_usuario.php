
<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$tipo_usuario = "usuario";

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_usuario/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO usuario (nome, email, senha, foto, tipo_usuario)
VALUES ('$nome', '$email', '$senha_nova', '$novo_nome', '$tipo_usuario')";

mysqli_query($conexao, $sql);

header("Location: index.php");
exit();
?>