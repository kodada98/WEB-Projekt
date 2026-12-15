<?php
$prices = [450, 1200, 320, 2500, 890, 1500, 3100];

echo "<h1>Sklad elektroniky - přehled položek</h1>";
echo "<h2>1. Základní udaje </h2>";
$prices[]=" 950";
echo "Celkovy počet položek".count($prices);
echo "Prvni položka".$prices[0]."|"."Posledni položka".$prices[8];
echo "<br>";
echo "<h2>2. Tabulka zboží</h2>";
echo "<br>";


echo "<h2>3-Statistika skladu</h2>";
$sum =0;
foreach ($prices as $price) {
    $sum += $price;
}
$max=0;
foreach ($prices as $price) {
    if ($price>$max) {
        $max = $price;
    }
}
$rozmezi=0;
foreach ($prices as $price) {
    if ($price >500 && $price < 1500) {
        $rozmezi++;
    }
}
$delitelych100=0;
foreach ($prices as $price) {
    if ($delitelych100%100) {
        $delitelych100++;
    }

}
$prumer=$sum/count($prices);
echo "Prumerna cena zbozi ".$prumer."<br>";
echo "Nejdrazsi ".$max."<br>";
echo "Pocet v rozmezi 500-1500 kč:".$rozmezi."<br>";
echo "Pocet polozek delitelych 100".$delitelych100."<br>";



echo "<br>";
echo "<h2>Zpetny vypis cen";
foreach ($prices as $price) {
    echo $price."<br>";
}


