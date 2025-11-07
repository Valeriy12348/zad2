<?php
//instrukcje warunkowe
echo "<b>instrukcje warunkowe</b><br>" ;
$liczba = 7;

if ($liczba % 2 == 0) {
    echo "<b>Zadanie1.</b></br> $liczba jest parzysta<br>";
} else {
    echo "Zadanie1. $liczba jest nieparzysta<br>";
}


$a = 10;
$b = 5;

if ($b != 0 && $a % $b == 0) {
    echo "<b>Zadanie2.</b></br> $a jest podzielne przez $b<br>";
} else {
    echo "<b>Zadanie2.</b></br> $a nie jest podzielne przez $b<br>";
}



$x = 18;

if (($x >= 1 && $x <= 10) || ($x >= 17 && $x <= 21)) {
    echo "<b>Zadanie3.</b></br> $x należy do jednego z przedziałów<br>";
} else {
    echo "<b>Zadanie3.</b></br> $x nie należy do żadnego z przedziałów<br>";
}



$y = -3;

if ($y > 0) {
    echo "<b>Zadanie4.</b></br> $y jest większa od zera<br>";
} elseif ($y < 0) {
    echo "<b>Zadanie4.</b></br> $y jest mniejsza od zera<br>";
} else {
    echo "<b>Zadanie4.</b></br> $y jest równa zero<br>";
}



$wiek = 16;
echo "<b>Zadanie5.</b><br>";
if ($wiek < 11) {
    echo "dziecko<br>";
} elseif ($wiek <= 17) {
    echo "nastolatek<br>";
} else {
    echo "dorosły<br>";
}

echo "<b>Zadanie6.</b><br>";
$ha = "Haslo22345g";
$has = strlen($ha);
$dlugosc = $has;

if ($dlugosc < 5) {
    echo "$ha - bardzo słabe hasło<br>";
} elseif ($dlugosc <= 8) {
    echo "$ha - słabe hasło<br>";
} elseif ($dlugosc <= 11) {
    echo "$ha - silne hasło<br>";
} else {
    echo "$ha - bardzo silne hasło<br>";
}


echo "<b>Zadanie7.</b><br>";
$rok = 2000;

if ($rok >= 1582) {
    if ($rok % 400 == 0 || ($rok % 4 == 0 && $rok % 100 != 0)) {
        echo "Rok $rok jest przestępny – luty ma 29 dni<br>";
    } else {
        echo "Rok $rok nie jest przestępny – luty ma 28 dni<br>";
    }
} else {
    echo "Rok $rok jest sprzed reformy kalendarza<br>";
}


echo "<b>Zadanie8.</b><br>";
$a = 12;
$b = 7;
$c = 15;

$min = $a;
if ($b < $min) $min = $b;
if ($c < $min) $min = $c;

echo "Najmniejsza liczba to: $min<br>";

echo "<b>Zadanie9.</b><br>";
$a = 5;
$b = 3;
$c = 5;

if ($a == $b || $a == $c || $b == $c) {
    echo "Wśród liczb są co najmniej dwie takie same<br>";
} else {
    echo "Wszystkie liczby są różne<br>";
}



//Tablice 
echo "<b>Zadanie1.</b><br>";
echo "<b>tablice</b><br>";
$tablica = array(7, 3, 1, 6, 9, 5, 4, 10, 3, 2, 4, 3, 6, 12, 15, 4);
echo "<b>Zadanie2.</b><br>";
echo "Elementy tablicy (for):<br>";
for ($i = 0; $i < count($tablica); $i++) {
    echo $tablica[$i] . " ";
}
echo "<br><br>";
echo "<b>Zadanie3.</b><br>";
echo "Elementy tablicy (foreach):<br>";
foreach ($tablica as $element) {
    echo $element . " ";
}
echo "<br><br>";
echo "<b>Zadanie4.</b><br>";
$min = min($tablica);
$max = max($tablica);
echo "Minimalny element: $min<br>";
echo "Maksymalny element: $max<br><br>";


$suma = array_sum($tablica);
$srednia = $suma / count($tablica);
echo "Średnia arytmetyczna: $srednia<br><br>";


$iloscTrojek = 0;
foreach ($tablica as $liczba) {
    if ($liczba == 3) $iloscTrojek++;
}
echo "Ilość trójek: $iloscTrojek<br><br>";


$parzyste = 0;
$nieparzyste = 0;
foreach ($tablica as $liczba) {
    if ($liczba % 2 == 0)
        $parzyste++;
    else
        $nieparzyste++;
}
echo "Ilość liczb parzystych: $parzyste<br>";
echo "Ilość liczb nieparzystych: $nieparzyste<br><br>";

$sumaParzystych = 0;
$sumaNieparzystych = 0;
foreach ($tablica as $liczba) {
    if ($liczba % 2 == 0)
        $sumaParzystych += $liczba;
    else
        $sumaNieparzystych += $liczba;
}
echo "Suma liczb parzystych: $sumaParzystych<br>";
echo "Suma liczb nieparzystych: $sumaNieparzystych<br>";
?>


