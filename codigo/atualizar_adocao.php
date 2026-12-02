
<?php
require_once "conexao.php";
require_once "verificar_sessao.php";

$idadocao = $_POST['idadocao'];
$data_adocao = $_POST['data_adocao'];
$status = $_POST['status'];

$sql = "UPDATE adocao SET
data_adocao = '$data_adocao',
status = '$status'
WHERE idadocao = '$idadocao'";

mysqli_query($conexao, $sql);

header("Location: listar_adocoes.php");
exit();
