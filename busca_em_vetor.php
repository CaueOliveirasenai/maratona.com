<?php
$vetor = [12, 45, 7, 89, 23, 56, 9, 31, 18, 70];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $num = $_POST['num'];
    $encontrado = false;
    foreach ($vetor as $valor) {
        if ($valor == $num) {
            $encontrado = true;
            break;
        }
    }
    if ($encontrado) {
        echo "O número $num está presente no vetor.";
    } else {
        echo "O número $num NÃO está presente no vetor.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Busca Linear</title>
</head>
<body>
    <h2>Busca Linear em um Vetor</h2>
    <p>Vetor usado: [12, 45, 7, 89, 23, 56, 9, 31, 18, 70]</p>
    <form method="post">
        Digite um número para procurar: 
        <input type="number" name="num" required>
        <input type="submit" value="Buscar">
    </form>
</body>