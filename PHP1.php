<?php 
$Int = "steven"; 
$String = 2008;
$String2 = "2008";

echo $Int;
echo "<br>";
echo $String ;
echo "<br>";
echo $String2;
echo "<br>";

//Testa om vi kan addera string med string2
$stringX = $String + $String2;
echo $stringX;
//Resultat: Det fungerar att addera en string med en int.

//Testa vad som visas med 5.5 och 5+5 på variablerna.
$Add = 5 + 5;
$Decimal = 5.5;

echo "<br>";
echo $Add;
echo "<br>";
echo $Decimal;
echo "<br>";
//Resultat: Decimal visar 5.5 och add visar 10.

//extra: vad händer om vi testar addera båda?
$resultat = $Add + $Decimal;
echo $resultat;
echo "<br>";
//resultat: de adderas och visar 15.5.

//Testa hur == och === fungerar.
If ($String == $String2)
{
echo "Test1: det funkar!";
}
else
{
echo "Test1: det funkar inte :C";
}
echo "<br>";

If ($String === $String2)
{
echo "Test2: det funkar!";
}
else
{
echo "Test2: det funkar inte :C";
}
echo "<br>";

/*
Resultat: Utifrån test 1 ser vi att == jämför och funkar.
Då den säger att värderna är det samma. 
Utifrån test 2 kan vi se att === jämför deras Data typer
och det visar sig att även dock vi inte deklarerar någon data
typ så fixar den utifrån det värden som har lagts in. 
*/


/*
Hypotes: Variabelnamnet påverkar inte vilka värden som
sparas då den fungerar som en supervariabel och är inte sensitiv
till vad för data som sparas. Den kan också ha flera typer av
data. På grund utav detta kommer variabeln visa ex: 5.5 så som
den är men visa 5+5 som 10.

Funktion: En variabel i php declares med $ följt med valfritt
variabel namn. Används för att spara data

Resultat: Hypotesen stämde men det är inte en supervariabel
utan den anpassar sig till de värde som har lagts in (visas
i === testet) däremot något unikt är att även dock man använde
sig av decimal, int eller string kunde php fortfarade utföra
addition av de olika data typerna vilket antyder på att det
logiska funktioner som addition, när det används får variabler
även om dom är olika att adderas. Detta visades i test 1 då
vi adderade $string (int) med $string2 (string) och om vi
antar så kan vi säga att om $string2 istället var bokstäver
så skulle det displaya ex:2008Pelle. 

Detta är unikt för att andra programerings språk istället
gör så att en variabel är data typ sensitiv och det är 
svårt att addera en string med en int eller double. Men
php hanterar det otroligt bra utan att behöva coda så att
variabel temporärt byter typ för att kunna addera.
*/
?>

