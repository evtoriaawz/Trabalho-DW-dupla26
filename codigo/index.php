
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adote um Amigo</title>
    <style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f1f8f4;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}

h1 {
    color: #287a50;
    margin-bottom: 25px;
    font-size: 32px;
}

form {
    background-color: white;
    padding: 30px;
    width: 320px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

h2 {
    color: #287a50;
    margin-bottom: 20px;
    text-align: center;
}

input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-top: 5px;
}

input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #287a50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

input[type="submit"]:hover {
    background-color: #1d5c3b;
}

a {
    color: #287a50;
    text-decoration: none;
    margin-top: 15px;
}

a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>

    <h1>Adote um Amigo</h1>

    <h2>Entrar</h2>

    <form action="verificar_login.php" method="post">

        E-mail:
        <br>
        <input type="email" name="email" required>
        <br><br>

        Senha:
        <br>
        <input type="password" name="senha" required>
        <br><br>

        <input type="submit" value="Entrar">

    </form>

    <br>

    <a href="form_usuario.php">Não tem conta? Crie agora!</a>

</body>
</html>
