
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
        
/* Página de listagem de adoções */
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

/* Container das adoções */
.container-adocoes {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    margin-top: 30px;
}

/* Card de adoção */
.card-adocao {
    background-color: white;
    width: 280px;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.card-adocao p {
    color: #333;
    margin: 12px 0;
}

/* Situação da adoção */
.status {
    color: #218c80;
    font-weight: bold;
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
    margin-top: 25px;
}

.voltar:hover {
    background-color: #218c80;
}

    </style>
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
