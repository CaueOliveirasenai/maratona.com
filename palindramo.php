<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $palavra = strtolower(str_replace(' ', '', $_POST['palavra'])); 
    $invertida = strrev($palavra);
    if ($palavra == $invertida) {
        echo "A palavra/frase é um palíndromo.";
    } else {
        echo "A palavra/frase NÃO é um palíndromo.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verificar Palíndromo</title>
</head>
<body>
    <h2>Digite uma palavra ou frase</h2>
    <form method="post">
        <input type="text" name="palavra" required>
        <input type="submit" value="Verificar">
    </form>
</body>