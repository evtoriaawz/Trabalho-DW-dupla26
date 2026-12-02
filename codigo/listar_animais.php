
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
    while ($animal = mysqli_fetch_array($resultado)) {
    ?>

        <h2><?php echo $animal['nome']; ?></h2>

        <p>Espécie: <?php echo $animal['especie']; ?></p>

        <p>Idade: <?php echo $animal['idade']; ?> meses</p>

        <p>Sexo: <?php echo $animal['sexo']; ?></p>

        <p><?php echo $animal['descricao']; ?></p>

        <img src="imagem_animal/<?php echo $animal['foto']; ?>" width="150">

        <hr>

    <?php
    }
    ?>

</body>
</html>
