<?php
// Define ambiente nuvem ou local
$hostAtual = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
$isNuvem = (str_contains($hostAtual, 'infinityfree') || str_contains($hostAtual, 'epizy'));

if ($isNuvem) {
    $db_host = 'sql205.infinityfree.com';
    $db_port = '3306';
    $db_name = 'if0_43517325_loja';
    $db_user = 'if0_43517325';
    $db_pass = 'CNOTmGCX8Z6Ea';
    $db_charset = 'utf8mb4';
} else {
    $db_host = 'localhost';
    $db_port = '3306';
    $db_name = 'loja_virtual';
    $db_user = 'root';
    $db_pass = '';
    $db_charset = 'utf8mb4';
}

$dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset={$db_charset}";

// Opções de segurança do PDO
$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $opcoes);
} catch (PDOException $e) {
    error_log("Erro de Conexão com o Banco de Dados [{$db_name}]: " . $e->getMessage());

    die("<div style='font-family:sans-serif; text-align:center; padding:50px;'>
            <h2 style='color:#ef4444;'>Ops! Falha ao conectar ao banco de dados.</h2>
            <p style='color:#64748b; margin: 12px 0;'>Se estiver no XAMPP, verifique se o MySQL está ativo no painel do XAMPP.</p>
            <p><a href='instalar_banco.php' style='display:inline-block; padding:10px 20px; background:#2563eb; color:#fff; text-decoration:none; border-radius:6px; font-weight:bold;'>Executar Instalação Automática do Banco</a></p>
         </div>");
}
