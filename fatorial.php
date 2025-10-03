<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = (int) $_POST['numero'];
    $fatorial = 1;
    if ($n < 0) {
        echo "<p style='color:red'>Não existe fatorial para números negativos.</p>";
    } else {
        for ($i = 1; $i <= $n; $i++) {
            $fatorial *= $i;
        }
        echo "<h2>O fatorial de $n é: $fatorial</h2>";
    }
}
?>
<form method="post">
    <label>Digite um número: </label>
    <input type="number" name="numero" min="0" required>
    <button type="submit">Calcular</button>
</form>