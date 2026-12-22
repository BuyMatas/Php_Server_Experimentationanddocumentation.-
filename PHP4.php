<?php
$int1 = 20;
$int2 = 30;


//Namngiven funktion
function Add($int1, $int2)
{
$Temp = $int1 + $int2;
$int = $Temp / 2;
return $int;
}
$int = Add($int1, $int2);
echo $int;
echo "<br>";


//Annonym funktion
$Add = function($int1, $int2)
{
    $Temp = $int1 + $int2;
    $int = $Temp / 2;
    return $int;
};
$int = $Add($int1, $int2);
echo $int;
echo "<br>";


//Arrow funktion
$Add = fn($int1, $int2) => ($int1 + $int2) / 2;
$int = $Add($int1, $int2);
echo $int;

/*
Annonym och arrow funktion gör att funktionen är gömd bakom en
variabel medans en nämnd funktion är byggd som en normal funktion.
Skillnaden mellan annonym och arrow function är simpliciteten
av funktionen. Arrow funktionen gör det mycket simplare. 
*/
?>