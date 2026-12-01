<?php
/**
 * ==============================================================================
 * PROJETO FINAL: LOJA VIRTUAL - TechWave Store
 * Arquivo: instalar_banco.php
 * Utilitário de Instalação e Visualização do Dump SQL do Banco de Dados
 * ==============================================================================
 */

$mensagem = '';
$sucesso = false;
$arquivoSql = __DIR__ . '/sql/banco.sql';

if (!file_exists($arquivoSql)) {
    $arquivoSql = __DIR__ . '/banco.sql';
}

$conteudoSql = file_exists($arquivoSql) ? file_get_contents($arquivoSql) : '-- Arquivo sql/banco.sql não localizado.';

// Executa a importação automática do dump se solicitado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['executar_dump'])) {
    try {
        // Conexão inicial com o MySQL local sem selecionar o banco
        $pdoRoot = new PDO("mysql:host=localhost;port=3306;charset=utf8mb4", "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);

        // Executa todo o script SQL
        $pdoRoot->exec($conteudoSql);

        $sucesso = true;
        $mensagem = "Dump SQL executado com sucesso! O banco 'loja_virtual', as 6 tabelas InnoDB e os dados de teste foram criados/atualizados.";
    } catch (PDOException $e) {
        $mensagem = "Erro ao executar o dump SQL: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação & Dump SQL - TechWave Store</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0f172a; color: #f8fafc; line-height: 1.6; padding: 30px 20px; }
        .container { max-width: 900px; margin: 0 auto; background: #1e293b; border-radius: 12px; border: 1px solid #334155; padding: 32px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        h1 { font-size: 24px; color: #38bdf8; margin-bottom: 8px; }
        p.sub { color: #94a3b8; font-size: 14px; margin-bottom: 24px; }
        .alert { padding: 14px 18px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #064e3b; color: #a7f3d0; border: 1px solid #059669; }
        .alert-error { background: #7f1d1d; color: #fecaca; border: 1px solid #dc2626; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; }
        button, a.btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; transition: 0.2s; border: none; }
        .btn-primary { background: #2563eb; color: #ffffff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #334155; color: #f8fafc; }
        .btn-secondary:hover { background: #475569; }
        .code-container { position: relative; background: #090d16; border: 1px solid #334155; border-radius: 8px; overflow: hidden; }
        .code-header { background: #1e293b; padding: 10px 16px; font-size: 13px; color: #94a3b8; border-bottom: 1px solid #334155; display: flex; justify-content: space-between; align-items: center; }
        pre { padding: 16px; overflow-x: auto; font-family: "Consolas", "Courier New", monospace; font-size: 12px; color: #e2e8f0; line-height: 1.5; max-height: 480px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dump SQL do Banco de Dados</h1>
        <p class="sub">TechWave Store - Script DDL/DML Completo (MySQL / InnoDB / MariaDB)</p>

        <?php if (!empty($mensagem)): ?>
            <div class="alert <?= $sucesso ? 'alert-success' : 'alert-error' ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <div class="actions">
            <form method="POST" style="display:inline;">
                <input type="hidden" name="executar_dump" value="1">
                <button type="submit" class="btn btn-primary">Executar Dump Automaticamente no XAMPP</button>
            </form>
            <a href="index.php" class="btn btn-secondary">Ir para a Loja Virtual</a>
            <a href="banco.sql" download class="btn btn-secondary">Baixar banco.sql</a>
        </div>

        <div class="code-container">
            <div class="code-header">
                <span>Arquivo: sql/banco.sql</span>
                <span>Tamanho: <?= strlen($conteudoSql) ?> bytes</span>
            </div>
            <pre><code><?= htmlspecialchars($conteudoSql) ?></code></pre>
        </div>
    </div>
</body>
</html>
