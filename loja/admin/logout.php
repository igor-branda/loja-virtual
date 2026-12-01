<?php
require_once __DIR__ . '/../includes/funcoes.php';

unset($_SESSION['admin_id']);
unset($_SESSION['admin_usuario']);

setMensagem('info', 'Sessão administrativa encerrada com sucesso.');
header('Location: login.php');
exit;
