<?php
$nombre1 = "Lucia";
$nombre2 = "Venegas ";

$parte1 = substr($nombre1, 0, ceil(strlen($nombre1) / 2));
$parte2 = substr($nombre2, floor(strlen($nombre2) / 2));

$alias = $parte1 . $parte2;

echo "El alias es: " . strtolower($alias) . "<br>";

$porcentaje = 0;

$porcentaje += strlen($nombre1) + strlen($nombre2);

if (str_contains(strtolower($nombre1), 'a')) { $porcentaje += 15; }
if (str_contains(strtolower($nombre2), 'a')) { $porcentaje += 15; }

$porcentaje += random_int(0, 30);

echo "El porcentaje de compatibilidad es: " . $porcentaje . "%";
?>