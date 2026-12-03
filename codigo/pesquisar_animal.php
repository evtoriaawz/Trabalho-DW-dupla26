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
    <style>
        /* Página de pesquisa */
body {
    font-family: Arial, sans-serif;
    background-color: #cce7e3ff;
    text-align: center;
    margin: 0;
    padding: 40px 20px;
}

h1 {
    color: #218c80;
    margin-bottom: 25px;
}

h2 {
    color: #218c80;
}

/* Formulário de pesquisa */
form {
    background-color: white;
    width: 350px;
    margin: auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

/* Campo de pesquisa */
input[type="text"] {
    width: 65%;
    padding: 10px;
    border: 1px solid #b2e8df;
    border-radius: 5px;
    box-sizing: border-box;
}

/* Botão pesquisar */
input[type="submit"] {
    background-color: #55bfae;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #218c80;
}

/* Resultados */
.container-animais {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    margin-top: 30px;
}

/* Card dos animais */
.card-animal {
    background-color: white;
    width: 260px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.card-animal p {
    color: #333;
    margin: 10px 0;
}

/* Mensagem */
.mensagem {
    background-color: white;
    width: 300px;
    margin: 30px auto;
    padding: 20px;
    border-radius: 10px;
    color: #333;
}

/* Botão voltar */
.voltar {
    display: inline-block;
    background-color: #55bfae;
    color: white;
    padding: 10px 25px;
    border-radius: 5px;
    text-decoration: none;
    margin-top: 30px;
}

.voltar:hover {
    background-color: #218c80;
}
    </style>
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