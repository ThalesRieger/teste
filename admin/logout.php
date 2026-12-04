<?php
require __DIR__ . '/../includes/conexao.php';
require __DIR__ . '/../includes/funcoes.php';
$_SESSION = [];
session_destroy();
redirecionar('login.php');
