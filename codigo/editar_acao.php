
<?php
require_once "conexao.php";
require_once "verificar_sessao.php";

$idadocao = $_GET['idadocao'];

$sql = "SELECT * FROM adocao WHERE idadocao = '$idadocao'";
$resultado = mysqli_query($conexao, $sql);

$adocao = mysqli_fetch_assoc($resultado);

if (!$adocao) {
    die("Adoção não encontrada!");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar adoção</title>
</head>
<body>

    <h1>Editar adoção</h1>

    <form action="atualizar_adocao.php" method="post">

        <input type="hidden" name="idadocao"
        value="<?php echo $adocao['idadocao']; ?>">

        Data da adoção:
        <input type="date" name="data_adocao"
        value="<?php echo $adocao['data_adocao']; ?>">
        <br><br>

        Status:
        <select name="status">
            <option value="Pendente"
            <?php if ($adocao['status'] == 'Pendente') echo 'selected'; ?>>
                Pendente
            </option>

            <option value="Aprovada"
            <?php if ($adocao['status'] == 'Aprovada') echo 'selected'; ?>>
                Aprovada
            </option>

            <option value="Recusada"
            <?php if ($adocao['status'] == 'Recusada') echo 'selected'; ?>>
                Recusada
            </option>
        </select>

        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

    <br>
    <a href="listar_adocoes.php">Voltar</a>

</body>
</html>
