
<?php
require_once "conexao.php";
require_once "verificar_sessao.php";

$sql = "SELECT * FROM animal WHERE situacao = 'Disponível'";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Animais disponíveis</title>
</head>
<body>

    <h1>Animais disponíveis para adoção</h1>

    <a href="home.php">Voltar</a>

    <br><br>

    <?php
    while ($adocao = mysqli_fetch_array($resultado)) {
    ?>

        <h2><?php echo $adocao['data_adocao']; ?></h2> 

        <p>Data de adoção: <?php echo $adocao['data_adocao']; ?></p>

        <p>Situação: <?php echo $adocao['situacao']; ?></p>

        <hr>

    <?php
    }
    ?>

</body>
</html>
