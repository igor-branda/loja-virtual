<?php
// Inicia sessão com cookies HttpOnly
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Escapa saída HTML para evitar XSS
function e($valor): string {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

// Geração e validação de token CSRF
function gerarTokenCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function campoCSRF(): string {
    $token = gerarTokenCSRF();
    return '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
}

function validarTokenCSRF(?string $tokenEnviado): bool {
    if (empty($_SESSION['csrf_token']) || empty($tokenEnviado)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $tokenEnviado);
}

// Mensagens temporárias (flash) na sessão
function setMensagem(string $tipo, string $texto): void {
    if (!isset($_SESSION['mensagens'])) {
        $_SESSION['mensagens'] = [];
    }
    $_SESSION['mensagens'][] = [
        'tipo'  => $tipo,
        'texto' => $texto
    ];
}

function renderMensagens(): string {
    if (empty($_SESSION['mensagens'])) {
        return '';
    }

    $html = '<div class="alert-container">';
    foreach ($_SESSION['mensagens'] as $msg) {
        $tipoClasse = 'alert-' . e($msg['tipo']);
        $html .= '<div class="alert ' . $tipoClasse . '">';
        $html .= '<span>' . e($msg['texto']) . '</span>';
        $html .= '<button type="button" class="alert-close" onclick="this.parentElement.remove();">&times;</button>';
        $html .= '</div>';
    }
    $html .= '</div>';

    unset($_SESSION['mensagens']);

    return $html;
}

// Formatação de moeda, data e documentos
function formatarPreco($valor): string {
    $num = (float)$valor;
    return 'R$ ' . number_format($num, 2, ',', '.');
}

function formatarData(?string $data, bool $incluirHora = true): string {
    if (!$data) return '-';
    $formato = $incluirHora ? 'd/m/Y H:i' : 'd/m/Y';
    $timestamp = strtotime($data);
    return $timestamp ? date($formato, $timestamp) : $data;
}

function limparNumeros(?string $doc): string {
    return preg_replace('/\D/', '', (string)$doc);
}

function formatarCpf(?string $cpf): string {
    $limpo = limparNumeros($cpf);
    if (strlen($limpo) !== 11) return (string)$cpf;
    return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $limpo);
}

function formatarCep(?string $cep): string {
    $limpo = limparNumeros($cep);
    if (strlen($limpo) !== 8) return (string)$cep;
    return preg_replace('/(\d{5})(\d{3})/', '$1-$2', $limpo);
}

// Valida os dígitos verificadores do CPF
function validarCpf(string $cpf): bool {
    $cpf = limparNumeros($cpf);

    if (strlen($cpf) !== 11) {
        return false;
    }

    if (preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }

    $soma = 0;
    for ($i = 0; $i < 9; $i++) {
        $soma += (int)$cpf[$i] * (10 - $i);
    }
    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : 11 - $resto;
    if ((int)$cpf[9] !== $digito1) {
        return false;
    }

    $soma = 0;
    for ($i = 0; $i < 10; $i++) {
        $soma += (int)$cpf[$i] * (11 - $i);
    }
    $resto = $soma % 11;
    $digito2 = ($resto < 2) ? 0 : 11 - $resto;
    if ((int)$cpf[10] !== $digito2) {
        return false;
    }

    return true;
}

// Controle de autenticação (cliente e admin)
function clienteEstaLogado(): bool {
    return !empty($_SESSION['cliente_id']);
}

function getClienteLogado(): ?array {
    if (!clienteEstaLogado()) {
        return null;
    }
    return [
        'id'    => $_SESSION['cliente_id'],
        'nome'  => $_SESSION['cliente_nome'] ?? 'Cliente',
        'email' => $_SESSION['cliente_email'] ?? ''
    ];
}

function exigirLoginCliente(string $redirecionarPara = 'login.php'): void {
    if (!clienteEstaLogado()) {
        setMensagem('aviso', 'Por favor, entre em sua conta para continuar.');
        header("Location: {$redirecionarPara}");
        exit;
    }
}

function adminEstaLogado(): bool {
    return !empty($_SESSION['admin_id']);
}

function exigirLoginAdmin(string $redirecionarPara = 'login.php'): void {
    if (!adminEstaLogado()) {
        setMensagem('erro', 'Acesso restrito a administradores. Faça login primeiro.');
        header("Location: {$redirecionarPara}");
        exit;
    }
}

function contarItensCarrinho(): int {
    if (empty($_SESSION['carrinho']) || !is_array($_SESSION['carrinho'])) {
        return 0;
    }
    return array_sum($_SESSION['carrinho']);
}

function getCategorias(PDO $pdo): array {
    try {
        $stmt = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erro ao buscar categorias: " . $e->getMessage());
        return [];
    }
}
