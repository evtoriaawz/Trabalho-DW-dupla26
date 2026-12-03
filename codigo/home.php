<?php
require_once "verificar_sessao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adote um Amigo</title>
    <style>
        
body {
    font-family: Arial, sans-serif;
    background-color: #cce7e3ff;
    text-align: center;
    margin: 0;
    padding: 50px 20px;
}

h1 {
    color: #218c80;
    font-size: 36px;
}

h2 {
    color: #333;
    margin-top: 30px;
}

p {
    color: #444;
    font-size: 18px;
    margin-bottom: 30px;
}

.menu {
    background-color: white;
    width: 320px;
    margin: auto;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.menu a {
    display: block;
    background-color: #55bfae;
    color: white;
    padding: 12px;
    margin: 12px 0;
    border-radius: 5px;
    text-decoration: none;
    transition: 0.3s;
}

.menu a:hover {
    background-color: #218c80;
}

.menu .sair {
    background-color: #777;
}

.menu .sair:hover {
    background-color: #444;
}

    </style>
</head>
<body>

    <h1>Adote um Amigo</h1>

    <h2>Bem-vindo ao nosso site de adoção!</h2>

    <p>Encontre um animalzinho para adotar.</p>

    <a href="listar_animais.php">Ver animais disponíveis</a>
    <br><br>
    <a href="form_animal.php">Cadastrar animal</a>
    <br><br>
    <a href="pesquisar_animal.php">Pesquisar animal</a>
    <br><br>
    <a href="listar_adocoes.php">Ver adoções</a>

    <br><br>

    <a href="sair.php">Sair</a>

</body>
</html>