<?php
declare(strict_types=1);

// Formateja un import: 1234.5 => 1.234,50€
function euros(float $import): string{
       return number_format($import, 2, ',', '.') . '€';
}

// Calcula el preu final d'un import sumant-hi l'IVA corresponent.
function ambIva(float $base, float $percentatge = 21.0): float {
       return round($base * (1 + $percentatge / 100), 2);
}

// Comprova si una cadena de text és una adreça IPv4 vàlida.
function ipValida(string $ip): bool {
       return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false;
}

// Llegeix un fitxer CSV i el converteix en un llistat d'arrays associatius on les claus són els noms de les columnes.
function llegirCsv(string $fitxer, string $separador = ';'): array {
       $f = fopen($fitxer, 'r');
       if ($f === false) {
              throw new RuntimeException("No s'ha pogut obrir el fitxer $fitxer");
       }
       $capcalera = fgetcsv($f, null, $separador, '"', '');
       $files = [];
       while (($fila = fgetcsv($f, null, $separador, '"', '')) !== false) {
              $files[] = count($fila) === count($capcalera)
                     ? array_combine($capcalera, $fila)
                     : ['_error' => implode($separador, $fila)];
}
       fclose($f);
       return $files;
}