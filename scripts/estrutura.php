<?php
// Uso (no terminal): php scripts/estrutura.php
if (PHP_SAPI !== 'cli') exit('Execute pelo terminal.');
require __DIR__ . '/../includes/conexao.php';
foreach ($pdo->query('SHOW TABLES')->fetchAll() as $t) {
    $nome = implode('', $t);
    echo "\n== $nome ==\n";
    foreach ($pdo->query("SHOW COLUMNS FROM `$nome`") as $c) {
        echo $c['Field'] . ' - ' . $c['Type'] . "\n";
    }
}