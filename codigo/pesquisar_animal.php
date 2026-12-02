<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$pesquisa = "";

if (isset($_GET['pesquisa'])) {
    $pesquisa = $_GET['pesquisa'];
}

$sql = "SELECT * FROM animal
WHERE nome LIKE '%$pesquisa%'
OR especie LIKE '%$pesquisa%'";

$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pesquisar animais</title>
</head>
<body>

    <h1>Pesquisar animais</h1>

    <form action="pesquisar_animal.php" method="get">
        <input type="text" name="pesquisa" placeholder="Nome ou espécie">
        <input type="submit" value="Pesquisar">
    </form>

    <?php
    while ($animal = mysqli_fetch_array($resultado)) {
    ?>
        <h2><?php echo $animal['nome']; ?></h2>
        <p>Espécie: <?php echo $animal['especie']; ?></p>
        <p>Idade: <?php echo $animal['idade']; ?> meses</p>
        <hr>
    <?php
    }
    ?>

    <a href="home.php">Voltar</a>

</body>
</html>