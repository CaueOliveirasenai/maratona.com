<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $celsius = $_POST['celsius'];
    $fahrenheit = ($celsius * 9/5) + 32;

    echo "$celsius °C equivalem a $fahrenheit °F";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Conversão Celsius → Fahrenheit</title>
</head>
<body>
    <h2>Conversor de Temperatura</h2>
    <form method="post">
        Temperatura em Celsius: 
        <input type="number" step="any" name="celsius" required>
        <input type="submit" value="Converter">
    </form>
</body>
</html>