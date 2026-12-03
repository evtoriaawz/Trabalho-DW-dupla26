<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar animal</title>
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

/* Formulário */
form {
    background-color: white;
    width: 350px;
    margin: auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    text-align: left;
}

/* Campos */
input, select, textarea {
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #b2e8df;
    border-radius: 5px;
    box-sizing: border-box;
}

/* Campos de texto */
input[type="text"],
input[type="number"],
select,
textarea {
    width: 100%;
}

/* Área de descrição */
textarea {
    height: 90px;
    resize: vertical;
}

/* Campo de foto */
input[type="file"] {
    width: 100%;
}

/* Checkboxes */
input[type="checkbox"] {
    accent-color: #218c80;
}

/* Botão cadastrar */
input[type="submit"] {
    background-color: #55bfae;
    color: white;
    border: none;
    width: 100%;
    cursor: pointer;
    margin-top: 15px;
    font-size: 16px;
}

input[type="submit"]:hover {
    background-color: #218c80;
}

/* Link voltar */
.voltar {
    display: inline-block;
    color: #144e47;
    text-decoration: none;
    margin-top: 20px;
}

.voltar:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>

    <h1>Cadastrar animal</h1>

    <form action="salvar_animal.php" method="post" enctype="multipart/form-data">

        Nome:
        <input type="text" name="nome" required>
        <br><br>

        Espécie:
        <input type="text" name="especie" required>
        <br><br>

        Idade em meses:
        <input type="number" name="idade" required>
        <br><br>

        Sexo:
        <select name="sexo" required>
            <option value="Macho">Macho</option>
            <option value="Fêmea">Fêmea</option>
        </select>
        <br><br>

        Descrição:
        <textarea name="descricao"></textarea>
        <br><br>

        Foto:
        <input type="file" name="foto" required>
        <br><br>

        Vacinado:
        <input type="checkbox" name="vacinado" value="1">
        <br><br>

        Castrado:
        <input type="checkbox" name="castrado" value="1">
        <br><br>

        <input type="submit" value="Cadastrar">

    </form>

    <br>
    <a href="home.php">Voltar</a>

</body>
</html>
