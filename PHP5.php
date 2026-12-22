<?php

//1-2
$numbers = [40, 50, 15, 25, 20, 30, 35, 5, 45, 10];

//array_filter
$function = function($numbers)
{
return $numbers > 5;
};
$result = array_filter($numbers, $function);
print_r($result);
echo "<br>";


//array_map
$function = function($number)
{
return ($number > 25) ? $number * 10 : $number;
};
$result = array_map($function, $numbers);
print_r($result);
echo "<br>";

//Eget exempel
$function = function($number)
{
return ($number * 2);
};
$result = array_map($function, $numbers);
print_r($result);
echo "<br>";


//3

//explode
$string = "Pelle,Stina,Alex";
$result = explode(",", $string);
print_r($result);
echo "<br>";
//Omvandlar string till array.

//implode
$string = ["Pelle", "Stina", "Alex"];
$result = implode(", ", $string);
echo $result;
echo "<br>";
//omvandlar array till string

//str_replace
$string = "Pelle och Stina är vänner";
echo $string;
echo "<br>";
$result = str_replace("Pelle", "Alex", $string);
echo $result;
echo "<br>";
$answer = str_replace("vänner", "fiender", $result);
echo $answer;
echo "<br>";
//kan byta ut delar av stringen till annat. 
?>