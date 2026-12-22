<?php
$Test = ["Pelle", 20];

echo $Test[0];
echo "<br>";
print_r($Test[0]);
echo "<br>";
var_dump($Test[0]);
echo "<br>";

echo $Test[1];
echo "<br>";
print_r($Test[1]);
echo "<br>";
var_dump($Test[1]);

/*
Svar: Echo och print r är det samma men med var_dump kan man
se vilken data typ den är, vilket värde den har samt vad det
faktiskt står. Echo och print r funkar bra för att displaya vad
som finns men print r är lite effektivar för arrayer medan
var dump can användas för att göra en mer nogran felsökning.

PHP-koden körs på webbservern, inte i webbläsaren. 
Servern bearbetar koden och skickar sedan resultatet,vanligtvis 
HTML, till webbläsaren som visar det för användaren.Själva 
PHP-koden skickas alltså aldrig till webbläsaren.
*/
?>