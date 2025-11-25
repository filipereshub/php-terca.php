<?php
// Arquivo: logout.php
// Propósito: encerra a sessão do usuário e redireciona para a página de login.
// Controle de sessão: chama session_start() para acessar a sessão atual e session_destroy() para removê-la.
session_start();
session_destroy();
header("Location: login.php");
exit;
?>
<?php
session_start();
session_destroy();
header("Location: login.php");
exit;
?>
