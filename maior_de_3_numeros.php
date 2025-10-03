<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $n3 = $_POST['n3'];
    if ($n1 >= $n2 && $n1 >= $n3) {
        $maior = $n1;
    } elseif ($n2 >= $n1 && $n2 >= $n3) {
        $maior = $n2;
    } else {
        $maior = $n3;
    }
    echo "O maior número é: $maior";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Maior Número</title>
</head>
<body>
    <h2>Digite 3 números</h2>
    <form method="post">
        Número 1: <input type="number" name="n1" required><br><br>
        Número 2: <input type="number" name="n2" required><br><br>
        Número 3: <input type="number" name="n3" required><br><br>
        <input type="submit" value="Verificar">
    </form>
</body>
</html>