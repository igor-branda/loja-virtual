<?php
require_once __DIR__ . '/includes/funcoes.php';

unset($_SESSION['cliente_id']);
unset($_SESSION['cliente_nome']);
unset($_SESSION['cliente_email']);

setMensagem('info', 'Sua sessão foi encerrada com sucesso. Volte sempre!');

header('Location: index.php');
exit;
