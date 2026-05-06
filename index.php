<?php

echo "ÚLOHA 1: ";
for ($i = 1; $i <= 100; $i++) {
    echo $i . " ";
}

echo "ÚLOHA 2: ";
for ($i = 1; $i <= 100; $i++) {
    if ($i <= 50) {
        echo $i . " ";
    } else {
        echo "hodně ";
    }
}

echo "ÚLOHA 3: ";
for ($i = 1; $i <= 100; $i++) {
    if ($i % 2 == 0) {
        echo $i . " ";
    }
}

echo "ÚLOHA 4: ";
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0) {
        echo $i . " ";
    }
}

echo "ÚLOHA 5: ";
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "BUM PRÁSK ";
    } elseif ($i % 3 == 0) {
        echo "BUM ";
    } elseif ($i % 5 == 0) {
        echo "PRÁSK ";
    } else {
        echo $i . " ";
    }
}

echo "ÚLOHA 6: ";
$veci = ["auto", "kolo", "telefon", "počítač", "stůl", "židle", "kniha", "láhev"];
foreach ($veci as $vec) {
    echo $vec . " ";
}

echo "ÚLOHA 7: ";
$slova = ["kočka", "slon", "veverka", "programování", "pes"];
foreach ($slova as $slovo) {
    if (strlen($slovo) > 5) {
        echo strtoupper($slovo) . " ";
    } else {
        echo $slovo . " ";
    }
}

echo "ÚLOHA 8: ";
$jmeno = "Petr";
$vek = 20;
echo "Ahoj, jmenuji se " . $jmeno . " a je mi " . $vek . " let.<br>";

echo "ÚLOHA 9: ";
echo "Hod kostkou: " . rand(1, 6) . "<br>";

echo "ÚLOHA 10: ";
$podmet = ["Kočka", "Pes", "Veverka", "Kůň", "Pták"];
$prisudek = ["jí", "vidí", "nese", "hledá", "drží"];
$predmet = ["jablko", "batoh", "list", "míč", "klobouk"];

$nahodnyPodmet = $podmet[rand(0, count($podmet) - 1)];
$nahodnyPrisudek = $prisudek[rand(0, count($prisudek) - 1)];
$nahodnyPredmet = $predmet[rand(0, count($predmet) - 1)];

echo $nahodnyPodmet . " " . $nahodnyPrisudek . " " . $nahodnyPredmet . ".";

?>