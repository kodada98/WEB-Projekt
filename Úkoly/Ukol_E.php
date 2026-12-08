<?php
$product = [
    "Název" => "Banán",
    "Kategorie" => "Ovoce",
    "Cena" => "25",
    "Skladem" => "Ano"
    ];
echo "<table border='1'>";
foreach ($product as $key => $value) {
echo "<tr><th>$key</th><td>$value</td></tr>";

}
echo "</table>";