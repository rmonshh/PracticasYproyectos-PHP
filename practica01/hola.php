<?php

// Constant: un valor que no canvia
const INSTITUT = 'Institut Exemple';

// Variables: sempre comencen per $ i el tipus es dedueix del valor
$cicle = 'SMX';
$curs = 2;
$notaMitjana = 7.35;
$teFibra = true;
$aules = ['A2.1', 'A2.2', 'CPD'];
$tutor = null;

echo "Benvinguts a " . INSTITUT . "\n";
echo "Curs: {$curs}n de $cicle\n";
echo 'Amb cometes simples no s\'interpola: $cicle' . "\n";
echo "Hi ha " . count($aules) . " aules: " . implode(', ', $aules) . "\n";

//var_dump mostra el tipus i el valor: imprescindible per depurar
var_dump($curs, $notaMitjana, $teFibra, $tutor);
echo "Tipus de \$aules: " . gettype($aules) . "\n";

// Conversions automàtiques i explícites
$text = "8 GB";
echo (int) $text + 8, " GB en total\n";
echo "Versió de PHP: " . PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION . "\n";

