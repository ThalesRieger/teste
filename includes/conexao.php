<?php
// Conexão SOMENTE PARA DESENVOLVIMENTO (XAMPP local).
// Banco criado pelo arquivo sql/horizonte_livre_turismo.sql.
// Ao publicar o site, troque estes dados pelos do servidor final
// e coloque $modo_dev = false.
$modo_dev = true;   // true = mostra o motivo real do erro de conexão
$host = 'localhost';
$porta = 3306;      // se o MySQL do XAMPP usa outra porta (ex.: 3307), mude aqui
$banco = 'horizonte_livre_turismo';
$usuario = 'root';
$senha = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4", $usuario, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $ex) {
    http_response_code(500);
    exit($modo_dev
        ? 'Erro de conexão: ' . htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8')
        : 'Não foi possível conectar ao banco de dados.');
}
