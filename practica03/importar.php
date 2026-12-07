<?php
declare(strict_types=1);
require __DIR__ . '/funcions.php';

$files = llegirCsv(__DIR__ . '/compres.csv');
$perProveidor = [];
$errors = [];


foreach ($files as $num => $f) {
    $linia = $num + 2;              // +1 per la capçalera, +1 perquè comença a 0
    $numeric = is_numeric($f['quantitat'] ?? '') && is_numeric($f['preu_unitari'] ?? '');
    if (isset($f['_error']) || !$numeric) {
        $errors[] = "Línia $linia ignorada: " . ($f['_error'] ?? implode(';', $f));
       continue; 
       }
       $import = (int) $f['quantitat'] * (float) $f['preu_unitari'];
       $perProveidor[$f['proveidor']] ??= ['articles' => 0, 'base' => 0.0];
       $perProveidor[$f['proveidor']]['articles'] += (int) $f['quantitat'];
       $perProveidor[$f['proveidor']]['base'] += $import;
}

ksort($perProveidor);
foreach ($perProveidor as $nom => &$dades) {
    $dades['base'] = round($dades['base'], 2);
    $dades['total'] = ambIva($dades['base']);
    printf("%-15s %3d articles  base %12s  amb IVA %12s\n",
        $nom, $dades['articles'], euros($dades['base']), euros($dades['total']));
}
unset($dades);
echo implode("\n", $errors), "\n";

$informe = [
    'generat' => '2026-10-31',
    'proveidors' => $perProveidor,
    'total' => ambIva(array_sum(array_column($perProveidor, 'base'))),
    'errors' => count($errors),
];
file_put_contents(__DIR__ . '/informe.json',
    json_encode($informe, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Desat informe.json (" . filesize(__DIR__ . '/informe.json') . " bytes)\n";
// Amb strict_types, un tipus incorrecte és un error
try {
    echo euros('12.5');
} catch (TypeError $e) {
    echo "TypeError: " . $e->getMessage() . "\n";
}
echo "Exemples: " . euros(ambIva(100, percentatge: 10)) . " · "
    . (ipValida('192.168.1.300') ? 'IP vàlida' : 'IP no vàlida') . "\n";