<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numeros = [
        $_POST['n1'],
        $_POST['n2'],
        $_POST['n3'],
        $_POST['n4'],
        $_POST['n5']
    ];
    $soma = array_sum($numeros);
    $media = $soma / count($numeros);
    $maior = max($numeros);
    $menor = min($numeros);
    echo "Números digitados: " . implode(", ", $numeros) . "<br>";
    echo "Soma: $soma<br>";
    echo "Média: $media<br>";
    echo "Maior: $maior<br>";
    echo "Menor: $menor<br>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Soma e Média</title>
</head>
<body>
    <h2>Digite 5 números</h2>
    <form method="post">
        <input type="number" name="n1" required><br><br>
        <input type="number" name="n2" required><br><br>
        <input type="number" name="n3" required><br><br>
        <input type="number" name="n4" required><br><br>
        <input type="number" name="n5" required><br><br>
        <input type="submit" value="Calcular">
    </form>
</body>
</html>