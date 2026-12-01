<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[]=24;
echo "<h1>Vyhodnoceni písemneho testu</h1>";
echo "<h2>A- Základni údaje</h2><br>";
echo count($points);
echo $points[7];
echo $points[8];
echo "<h2>B- Seznam výsledků";
foreach ($points as $point) {
    echo "<ol>
<li>$point</li>
</ol>";
}


