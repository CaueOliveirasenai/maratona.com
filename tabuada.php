<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
</head>
<body>
    <h2>Tabuada</h2>

    <form method="post">
        Digite um número : <input type="number" name="numero" required>
        <input type="submit" value="Gerar">
    </form>

    <?php
    if(isset($_POST['numero'])) {
        $num = $_POST['numero'];
        echo "<h3>Tabuada do $num</h3>";

        for ($i = 1; $i <= 10; $i++) {
            $resultado = $num * $i;
            echo "$num x $i = $resultado <br> ";
        }

    }
    ?>

</body>
</html>