<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[]=24;
echo "<h1>Vyhodnoceni písemneho testu</h1>";

echo "<h2>A- Základni údaje</h2>";

echo "Celkovy pocet zaku : ".count($points)."<br>";
echo "<br>";
echo "První výsledek: ".$points[0]."<br>";
echo "<br>";
echo "Posledni vysledek: ".$points[8]."<br>";
echo "<br>";
echo "<h2>B- Seznam výsledků</h2>";
echo "<ol>";
foreach ($points as $k) {
    echo "<li>".$k."</li>";
}
echo "</ol>";

echo "<h2>C-Součet a průměr</h2>";
$sum =0;
foreach ($points as $point) {
    $sum += $point;
}
$prumer=$sum/count($points);
echo "Celkovy pocet bodu ".$sum."<br>";
echo "<br>";
echo "Prumerny pocet bodu ".$prumer."<br>";

echo "<h2>D- Uspesnost zaku</h2>";
$pocetnad15 =0;
$pocetpod15=0;
foreach ($points as $point) {
    if ($point >=15) {
        $pocetnad15++;
    }
    if ($point <15) {
        $pocetpod15++;
    }
}
echo "Test splnilo ".$pocetnad15." zaků"."<br>";
echo "<br>";
echo "Test nesplnilo ".$pocetpod15." zaku"."<br>";

echo "<h2>E- Vyborny a maximum</h2><br>";
$pocetvybornych =0;
foreach ($points as $point) {
    if ($point >= 25) {
        $pocetvybornych++;
    }
}
echo "Pocet vybornych zaku ".$pocetvybornych."<br>";
echo "<br>";
echo "Nejvyssi dosazeny pocet bodu ".max($points)."<br>";





