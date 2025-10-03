<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $palavra = strtolower($_POST['palavra']);
    $vogais = ['a', 'e', 'i', 'o', 'u'];
    $contagem = 0;
    for ($i = 0; $i < strlen($palavra); $i++) {
        if (in_array($palavra[$i], $vogais)) {
            $contagem++;
        }
    }
    echo "A palavra '$palavra' possui $contagem vogal(is).";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contar Vogais</title>
</head>
<body>
    <h2>Digite uma palavra</h2>
    <form method="post">
        <input type="text" name="palavra" required>
        <input type="submit" value="Contar Vogais">
    </form>
</body>
</html>