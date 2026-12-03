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
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #cce7e3ff;
    text-align: center;
    margin: 0;
    padding: 40px 20px;
}

h1 {
    color: #218c80;
    text-align: center;
    margin-bottom: 25px;
}

h2 {
    color: #218c80;
}

/* Botão voltar */
.voltar {
    display: inline-block;
    background-color: #55bfae;
    color: white;
    padding: 10px 25px;
    border-radius: 5px;
    text-decoration: none;
    margin-bottom: 25px;
}

.voltar:hover {
    background-color: #218c80;
}

/* Organização dos animais */
.container-animais {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}

/* Card de cada animal */
.card-animal {
    background-color: white;
    width: 280px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    text-align: center;
}

/* Fotos */
.card-animal img {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
}

/* Informações */
.card-animal p {
    color: #333;
    margin: 10px 0;
}

/* Descrição */
.descricao {
    color: #555;
    font-size: 14px;
}

/* Mensagem sem animais */
.mensagem {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    width: 300px;
    margin: 30px auto;
    color: #333;
}
    </style>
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
