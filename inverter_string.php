<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $texto = $_POST['texto'];
    $invertido = strrev($texto);
    echo "Texto original: $texto<br>";
    echo "Texto invertido: $invertido";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inverter String</title>
</head>
<body>
    <h2>Digite um texto para inverter</h2>
    <form method="post">
        <input type="text" name="texto" required>
        <input type="submit" value="Inverter">
    </form>
</body>
</html>