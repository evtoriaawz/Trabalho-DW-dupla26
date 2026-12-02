 <?php
require_once "conexao.php";
require_once "verificar_sessao.php";

$nome = $_POST['nome'];
$especie = $_POST['especie'];
$idade = $_POST['idade'];
$sexo = $_POST['sexo'];
$descricao = $_POST['descricao'];

$vacinado = 0;
$castrado = 0;

if (isset($_POST['vacinado'])) {
    $vacinado = 1;
}

if (isset($_POST['castrado'])) {
    $castrado = 1;
}

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);
$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_animal/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$idusuario = $_SESSION['idusuario'];

$sql = "INSERT INTO animal
(nome, especie, idade, sexo, descricao, foto, vacinado, castrado, situacao, idusuario)
VALUES
('$nome', '$especie', '$idade', '$sexo', '$descricao', '$novo_nome', '$vacinado', '$castrado', 'Disponível', '$idusuario')";

mysqli_query($conexao, $sql);

header("Location: listar_animais.php");
exit();
?>
