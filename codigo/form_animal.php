
<?php
require_once "verificar_sessao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar animal</title>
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
