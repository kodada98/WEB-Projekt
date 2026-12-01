<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[]=24;
echo "<h1>Vyhodnoceni písemneho testu</h1>";
echo "<h2>A- Základni údaje</h2><br>";
echo "Celkovy pocet zaku : ".count($points)."<br>";

echo "První výsledek: ".$points[0]."<br>";

echo "Posledni vysledek: ".$points[8]."<br>";
echo "<h2>B- Seznam výsledků";
foreach ($points as $point) {
    echo "<ol>
<li>$point</li>
</ol>";
}
echo "<h2>C-Součet a průměr</h2><br>";
$sum =0;
foreach ($points as $point) {
    $sum += $point;
}
$prumer=$sum/count($points);
echo "Celkovy pocet bodu ".$sum."<br>";
echo "Prumerny pocet bodu ".$prumer."<br>";




