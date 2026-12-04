<?php
/* Cabeçalho comum. Defina $titulo antes de incluir este arquivo.
   Em páginas dentro de subpastas (admin/), defina também $raiz = '../'. */
$raiz = $raiz ?? '';
$pag = basename($_SERVER['SCRIPT_NAME']);
$ativo = fn($f) => $pag === $f ? ' active" aria-current="page' : '';
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo ?? 'Início') ?> | Horizonte Livre Turismo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= $raiz ?>assets/css/estilo.css">
</head>
<body>
<header>
<nav class="navbar navbar-expand-lg topo sticky-top">
  <div class="container">
    <a class="navbar-brand marca" href="<?= $raiz ?>index.php">Horizonte Livre</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link<?= $ativo('index.php') ?>" href="<?= $raiz ?>index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link<?= $ativo('servicos.php') ?>" href="<?= $raiz ?>servicos.php">Serviços</a></li>
        <li class="nav-item"><a class="nav-link<?= $ativo('pacotes.php') ?>" href="<?= $raiz ?>pacotes.php">Pacotes</a></li>
        <?php if (logado()): ?>
          <li class="nav-item"><a class="nav-link<?= $ativo('painel.php') ?>" href="<?= $raiz ?>admin/painel.php">Solicitações</a></li>
          <li class="nav-item"><a class="nav-link<?= $ativo('painel_pacotes.php') ?>" href="<?= $raiz ?>admin/painel_pacotes.php">Gerenciar pacotes</a></li>
          <li class="nav-item ms-lg-2"><a class="btn btn-outline-primary btn-sm" href="<?= $raiz ?>admin/logout.php">Sair</a></li>
        <?php else: ?>
          <li class="nav-item ms-lg-2"><a class="btn btn-primary btn-sm" href="<?= $raiz ?>admin/login.php">Entrar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
</header>
<main>
<?php if ($msg = flash()): ?>
  <div class="container pt-3"><p class="alert alert-success mb-0" role="status"><?= e($msg) ?></p></div>
<?php endif; ?>
