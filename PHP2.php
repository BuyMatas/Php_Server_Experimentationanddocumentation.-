<?php
$Indexarray = 
[
"Pelle",
"Stina",
"Alex",
"Steve",
"Maj"
];

$Associativarray = 
[
    [
    "Name" => "Pelle",
    "Age" => "18"
    ],

    [
    "Name" => "Stina",
    "Age" => "17"
    ],

    [
    "Name" => "Alex",
    "Age" => "21"
    ],

    [
    "Name" => "Steve",
    "Age" => "21"
    ],

    [
    "Name" => "Maj",
    "Age" => "16"
    ]
];

//Indexarray
foreach($Indexarray as $a)
{
echo $a;
};

//Associativarray
foreach($Associativarray as $a)
{
echo $a["Name"];
echo $a["Age"];
echo "<br>";
};


/*
Förklaring: Indexerad array är en array som använder sig av sina
typiska indexeringar av 0, 1, 2, ... Medans en assiociativ array
är en array som har "keys" det är bara en föklaring på att
istället för att man har 0, 1, 2 osv så använder man sig av 
namn för att kunna hantera mer complexa och större kod med 
ordentligt hierarki.

Funktion: Skapar en variabel med $ med på andra sidan av =
gör man an array genom brackets ([]). Och i exempel av echo 
skriver man echo $variabel[indexnmr/Key]

Svar: En for lop fungerar bra om du vill ha en specifik mängd.
Alltså om du vill ha 4 av studenterna istället för alla 5
men en foreach loop går genom varje student som finns och
visar dom. $key: vad heter den? $value: vad är värdet på det.
=>: kopplingen mellan key och valuen. 
*/

?>