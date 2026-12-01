<?php
/**
 * ==============================================================================
 * PROJETO FINAL: LOJA VIRTUAL - TechWave Store
 * Arquivo: includes/conexao.php
 * Conexão com o banco de dados MySQL/MariaDB utilizando PDO
 * Suporte Híbrido: Funciona automaticamente no InfinityFree (Nuvem) e no XAMPP (Local)
 *
 * ESQUEMA DO BANCO DE DADOS (DUMP SQL DE REFERÊNCIA):
 * O script SQL completo com a criação das 6 tabelas InnoDB e dados iniciais
 * encontra-se no arquivo /sql/banco.sql e /banco.sql.
 *
 * TABELAS:
 * 1. categorias     (id, nome)
 * 2. clientes       (id, nome, email, senha_hash, cpf, telefone, cep, logradouro, numero, complemento, bairro, cidade, uf, criado_em)
 * 3. administradores(id, usuario, senha_hash)
 * 4. produtos       (id, categoria_id, nome, descricao, preco, estoque, imagem, ativo, criado_em)
 * 5. compras        (id, cliente_id, data_compra, subtotal, frete, total, forma_pagamento, status, cep_entrega, endereco_entrega)
 * 6. itens_compra   (id, compra_id, produto_id, quantidade, preco_unitario)
 * ==============================================================================
 */

// Detecta se a aplicação está rodando na nuvem (InfinityFree) ou localmente (XAMPP)
$hostAtual = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
$isNuvem = (str_contains($hostAtual, 'infinityfree') || str_contains($hostAtual, 'epizy'));

if ($isNuvem) {
    // Configurações do Servidor de Hospedagem na Nuvem (InfinityFree)
    $db_host = 'sql205.infinityfree.com';
    $db_port = '3306';
    $db_name = 'if0_43517325_loja';
    $db_user = 'if0_43517325';
    $db_pass = 'CNOTmGCX8Z6Ea';
    $db_charset = 'utf8mb4';
} else {
    // Configurações Padrão do Ambiente Local (XAMPP phpMyAdmin)
    $db_host = 'localhost';
    $db_port = '3306';
    $db_name = 'loja_virtual';
    $db_user = 'root';
    $db_pass = '';
    $db_charset = 'utf8mb4';
}

// Data Source Name (DSN)
$dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset={$db_charset}";

// Opções de configuração do PDO para segurança e integridade
$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em caso de erro
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Retorna arrays associativos por padrão
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Utiliza prepared statements reais do banco
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

try {
    // Instancia a conexão PDO
    $pdo = new PDO($dsn, $db_user, $db_pass, $opcoes);
} catch (PDOException $e) {
    // Registra o erro no log interno do servidor Apache/PHP
    error_log("Erro de Conexão com o Banco de Dados [{$db_name}]: " . $e->getMessage());
    
    // Mensagem amigável de erro com link de auto-instalação
    die("<div style='font-family:sans-serif; text-align:center; padding:50px;'>
            <h2 style='color:#ef4444;'>Ops! Falha ao conectar ao banco de dados.</h2>
            <p style='color:#64748b; margin: 12px 0;'>Se estiver no XAMPP, verifique se o MySQL está ativo no painel do XAMPP.</p>
            <p><a href='instalar_banco.php' style='display:inline-block; padding:10px 20px; background:#2563eb; color:#fff; text-decoration:none; border-radius:6px; font-weight:bold;'>Executar Instalação Automática do Banco</a></p>
         </div>");
}
