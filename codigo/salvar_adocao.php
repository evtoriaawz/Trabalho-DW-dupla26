
<?php
require_once "conexao.php";

$data_adocao = $_POST['data_adocao'];
$situacao = $_POST['situacao'];

$adocao = "adocao";

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_usuario/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO adocao (data_adocao, situacao)
VALUES ('$data_adocao', '$situacao')";

mysqli_query($conexao, $sql);

header("Location: index.php");
exit();
?>