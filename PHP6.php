<?php 
/* 
echo "<pre>";
print_r($_SERVER);
echo "</pre>";

PHP_SELF: Sökvägen till det aktuella PHP-skriptet.
SERVER_NAME: Serverns värdnamn.
SERVER_PORT: Porten som servern använder.
REQUEST_METHOD: HTTP-metoden som användes, exempelvis GET eller POST.
HTTP_USER_AGENT: Information om webbläsaren och ofta operativsystemet.
*/

echo $_SERVER["HTTP_USER_AGENT"];
echo "<br>";

echo $_SERVER["REQUEST_METHOD"];
echo "<br>";

echo $_SERVER["REMOTE_ADDR"];

?>