<?php
$vetor = [34, 7, 23, 32, 5];
$tamanho = count($vetor);
for ($i = 0; $i < $tamanho - 1; $i++) {
    for ($j = 0; $j < $tamanho - $i - 1; $j++) {
        if ($vetor[$j] > $vetor[$j + 1]) {
            $temp = $vetor[$j];
            $vetor[$j] = $vetor[$j + 1];
            $vetor[$j + 1] = $temp;
        }
    }
}
echo "Vetor ordenado em ordem crescente:<br>";
foreach ($vetor as $num) {
    echo $num . " ";
}
?>