<?php

$servidor = [
       'nom' => 'SRV-WEB',
       'ip' => '192.268.10.20',
       'sistema' => 'Ubuntu Server 24.04',
       'serveis' => ['Apache 2.4', 'PHP 8.3', 'MAriaDB 10.11', 'SSH'],
       'discTotal' => 500,
       'discUsat' => 365,
];

$percentatge = round($servidor['discUsat'] / $servidor['discTotal'] * 100);
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Fitxa del servidor</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
       <h1>Fitxa de <?= $servidor['nom'] ?></h1>
       <div class="targeta">
              <p><strong>IP:</strong> <?= $servidor['ip'] ?></p>
              <strong>SO:</strong> <?= $servidor['sistema'] ?></p>
              <p><strong>Disc:</strong> <?= $servidor['discUsat'] ?> de <?= $servidor['discTotal'] ?> GB (<?= $percentatge ?>%)</p>
              <?php if ($percentatge > 70): ?>
                     <p class="avis">Atenció: el disc està gairebé ple!</p>
              <?php endif; ?>
              <h2>Serveis</h2>
              <ul>
              <?php foreach ($servidor['serveis'] as $servei): ?> // per recorrer un array i renderitzarlo
                     <li><?= $servei ?></li>
              <?php endforeach; ?>
              </ul>
              <p>Pàgina generada per PHP <?= PHP_MAJOR_VERSION ?>
              amb el mètode <?= $_SERVER['REQUEST_METHOD'] ?></p>
       </div>

</body>
</html>