<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar usuário</title>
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
    margin-bottom: 25px;
}

/* Formulário */
form {
    background-color: white;
    width: 300px;
    margin: auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    text-align: left;
}

/* Campos */
input {
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #b2e8df;
    border-radius: 5px;
    box-sizing: border-box;
}

/* Campos de texto */
input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
}

/* Campo de foto */
input[type="file"] {
    width: 100%;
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

/* Links */
a {
    color: #144e47;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>
    <form action="salvar_usuario.php" method="post" enctype="multipart/form-data">
        Nome: <br>
        <input type="text" name="nome"> <br><br>

        E-mail: <br>
        <input type="text" name="email"> <br><br>

        Senha: <br>
        <input type="text" name="senha"> <br><br>

        Foto: <br>
        <input type="file" name="foto"> <br><br>

        Tipo de usuário: <br>
        <input type="text" name="tipo_usuario"> <br><br>

        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>