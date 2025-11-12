<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>PHP</title>
</head>
<body>
    <pre>
<?php
#1.1
# Utwórz tablicę o nazwie dane_bazowe (lub tab1, zgodnie z oryginalnym poleceniem)
# zawierającą następujące liczby całkowite: 7, 3, 1, 6, 9, 5, 4, 10, 2, 2. 
$dane_bazowe = array(7, 3, 1, 6, 9, 5, 4, 10, 2, 2);

#2.1
# Stwórz funkcję odczytaj_komorke($tablica, $numer_komorki). 
# Używając tej funkcji, wypisz zawartość 5. komórki tablicy na ekran. 
function odczytaj_komorke($tablica, $numer_komorki) {
    echo $tablica[$numer_komorki];
}

odczytaj_komorke($dane_bazowe, 5);
echo '<br>';

#2.2
# Stwórz funkcję zmien_komorke($tablica, $numer_komorki, $nowa_wartosc). 
# Używając tej funkcji, zmień zawartość 7. komórki tablicy, wprowadzając 
# do niej wartość 12. Zapisz zwróconą, zmodyfikowaną tablicę. 
function zmien_komorke($tablica, $numer_komorki, $nowa_wartosc) {
    $tablica[$numer_komorki] = $nowa_wartosc;
    return $tablica;
}

$dane_bazowe = zmien_komorke($dane_bazowe, 7, 12);
print_r($dane_bazowe);
echo '<br>';

#3.1
# Stwórz funkcję skopiuj_tablice($zrodlo). Utwórz drugą tablicę o nazwie
# tablica_kopia (lub tab2) o tej samej wielkości co dane_bazowe. 
# Przepisz zawartość dane_bazowe do tablica_kopia. Zwróć tablica_kopia. 
function skopiuj_tablice($zrodlo) {
    $tablica_kopia = $zrodlo;
    return $tablica_kopia;
}

$tablica_kopia = skopiuj_tablice($dane_bazowe);
print_r($tablica_kopia);
echo '<br>';

#3.2
# Stwórz funkcję sumuj_indeksy($tablica_a, $tablica_b). Utwórz
# trzecią tablicę o nazwie tablica_sum (lub tab3) o tej samej
# wielkości co poprzednie. Zawartością komórek tablicy tablica_sum
# ma być suma komórek o tych samych indeksach tablic dane_bazowe i
# tablica_kopia. Zwróć tablica_sum. 
function sumuj_indeksy($tablica_a, $tablica_b) {
    for ($i = 0; $i < count($tablica_a); $i++) {
        $tablica_sum[$i] = $tablica_a[$i] + $tablica_b[$i];
    }
    return $tablica_sum;
}

$tablica_sum = sumuj_indeksy($dane_bazowe, $tablica_kopia);
print_r($tablica_sum);
echo '<br>';

#3.3
# Stwórz funkcję odwroc_kolejnosc_i_przepisz($zrodlo). Przepisz
# ponownie zawartość tablicy dane_bazowe do nowej tablicy (np.
# nadpisując tablica_kopia), jednak w odwrotnej kolejności (ostatni
# element dane_bazowe będzie pierwszym elementem nowej tablicy).
# Zwróć tę tablicę. 
function odwroc_kolejnosc_i_przepisz($zrodlo) {
    for ($i = count($zrodlo) - 1; $i >= 0; $i--) {
        $tablica_odwrotna[] = $zrodlo[$i];
    }
    return $tablica_odwrotna;
}

$tablica_odwrotna = odwroc_kolejnosc_i_przepisz($dane_bazowe);
print_r($tablica_odwrotna);
echo '<br>';

#4.1
# Stwórz funkcję oblicz_srednia($tablica).
# Funkcja powinna obliczyć
# i zwrócić średnią arytmetyczną wszystkich elementów w tablicy.
# Wyświetl średnią dla tablicy dane_bazowe (po modyfikacji z
# Zadania 2.2). 
function oblicz_srednia($tablica) {
    $suma = 0;
    for ($i = 0; $i < count($tablica); $i++) {
        $suma = $suma + $tablica[$i];
    }
    return $suma / count($tablica);
}

echo oblicz_srednia($dane_bazowe);
echo '<br>';

#4.2
# Stwórz funkcję znajdz_maksimum($tablica). Funkcja powinna znaleźć
# i zwrócić największą wartość w tablicy. Wyświetl największą
# wartość w tablicy tablica_sum. 
function znajdz_maksimum($tablica) {
    $najwieksza_liczba = 0;
    for ($i = 0; $i < count($tablica); $i++) {
        if ($tablica[$i] > $najwieksza_liczba) {
            $najwieksza_liczba = $tablica[$i];
        }
    }
    return $najwieksza_liczba;
}

echo znajdz_maksimum($tablica_sum);
?>
    </pre>
</body>
</html>
