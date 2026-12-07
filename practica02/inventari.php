<?php

// 1. Array d'equips amb arrays associatius
$equips = [
       ['codi' => 'PC-01', 'tipus' => 'ordinador', 'aula' => 'A2.1',
     'ram' => 16, 'preu' => 649.90, 'avariat' => false],
    ['codi' => 'PC-02', 'tipus' => 'ordinador', 'aula' => 'A2.1',
     'ram' => 8, 'preu' => 429.00, 'avariat' => true],
    ['codi' => 'PT-01', 'tipus' => 'portàtil', 'aula' => 'A2.2',
     'ram' => 16, 'preu' => 799.00, 'avariat' => false],
    ['codi' => 'IMP-01', 'tipus' => 'impressora', 'aula' => 'A2.1',
     'ram' => 0, 'preu' => 210.50, 'avariat' => true],
    ['codi' => 'SRV-01', 'tipus' => 'servidor', 'aula' => 'CPD',
     'ram' => 64, 'preu' => 2350.00, 'avariat' => false],
    ['codi' => 'PC-03', 'tipus' => 'ordinador', 'aula' => 'A2.2',
     'ram' => 32, 'preu' => 899.00, 'avariat' => false],
];

// 2. Quadrar els espais per fer la taula
function col(string $text, int $amplada): string {
       return mb_str_pad($text, $amplada);
}

// Fer la taula i Classificar la RAM amb if(elseif)
echo "INVENTARI\n";
echo col('Codi', 8), col('Tipus', 19), col('Aula', 6), col('RAM', 16), " Preu\n";
foreach ($equips as $e) {
       if ($e['ram'] === 0) {
              $nivell = '-';
       } elseif ($e['ram'] < 16) {
              $nivell = 'baixa';
       } elseif ($e['ram'] < 32) {
              $nivell = 'mitjana';
       } else {
              $nivell = 'alta';
       }
       $icona = match ($e['tipus']) {
              'ordinador' => '[PC]',
              'portàtil' => '[PC]',
              'impressora' => '[IMP]',
              default => '[SRV]',
       };
       echo col($e['codi'], 8), col("$icona {$e['tipus']}", 19), col($e['aula'], 6),
              col("{$e['ram']} GB ($nivell)", 16), sprintf('%10.2f', $e['preu']),
              $e['avariat'] ? ' ⚠' : '', "\n";
}

// Funcions d'arrays
$avariats = array_filter($equips, fn($e) => $e['avariat']);
$codis = array_column($equips, 'codi');
$total = array_sum(array_column($equips, 'preu'));
$ambIva = array_map(fn($e) => round($e['preu'] * 1.21, 2), $equips);

echo "\nAvariats: " . implode(', ', array_column($avariats, 'codi')) . "\n";
echo "Codis: " . implode(' ', $codis) . "\n";
echo "Valor total: " . number_format($total, 2, ',', '.') . " €\n";
echo "Preus amb IVA: " . implode(' | ', $ambIva) . "\n";
echo "Hi ha l'SRV-01? " . (in_array('SRV-01', $codis) ? 'sí' : 'no') . "\n";
usort($equips, fn($a, $b) => $b['preu'] <=> $a['preu']);
echo "El més car: {$equips[0]['codi']} ({$equips[0]['preu']} €)\n";

// Agrupar per aula: array associatiu d'arrays
$perAula = [];
foreach ($equips as $e) {
    $perAula[$e['aula']][] = $e['codi'];
}
ksort($perAula);
foreach ($perAula as $aula => $llista) {
    echo "$aula: " . count($llista) . " equips (" . implode(', ', $llista) . ")\n";
}


// for i while
echo "\nIP reservades: ";
for ($i = 10; $i <= 14; $i++) {
    echo "192.168.1.$i ";
}
echo "\n";
$intent = 1;
while ($intent <= 3) {
    $ok = $intent === 3; // PHP primero hace la comparación y después la asignación. $ok = ($intent === 3);
    echo "Intent $intent de connexió: " . ($ok ? 'correcte' : 'error') . "\n";
    if ($ok) {
break; }
$intent++; }




