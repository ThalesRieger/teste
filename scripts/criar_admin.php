<?php
// Uso (no terminal): php criar_admin.php "Nome" email@exemplo.com senha
// Apague este arquivo do servidor depois de usar.
if (PHP_SAPI !== 'cli') exit('Execute pelo terminal.');
require __DIR__ . '/../includes/conexao.php';
[, $nome, $email, $senha] = $argv + [null, null, null, null];
if (!$senha) exit("Uso: php criar_admin.php \"Nome\" email senha\n");
$pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (:n, :e, :h, 'admin')")
    ->execute(['n' => $nome, 'e' => $email, 'h' => password_hash($senha, PASSWORD_DEFAULT)]);
echo "Administrador criado.\n";
