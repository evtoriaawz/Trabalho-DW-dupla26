
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adote um Amigo</title>
    <style>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adote um Amigo</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #b2e8df;
            text-align: center;
            margin-top: 100px;
        }

        h1 {
            color: #218c80;
        }

        h2 {
            color: #333;
        }

        form {
            background-color: white;
            width: 300px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        input {
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #b2e8df;
            border-radius: 5px;
        }

        input[type="email"],
        input[type="password"] {
            width: 90%;
        }

        input[type="submit"] {
            background-color: #55bfae;
            color: white;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #218c80;
        }

        a {
            color: #218c80;
            text-decoration: none;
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
