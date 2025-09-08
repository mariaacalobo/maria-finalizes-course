<?php

// Termina a sessão do utilizador de forma segura e redirecioná-lo para a página de login.

// Inicia a sessão 
session_start();

// Verifica se a sessão está ativa antes de a destruir
if (isset($_SESSION['user_id'])) {
    // 3. Remove todas as variáveis da sessão
    $_SESSION = array();

    // Se a sessão usa cookies, também removemos os cookies da sessão
    // Isto destrói a sessão no navegador e não apenas no servidor
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Destrói a sessão
    session_destroy();
}

// Redireciona o utilizador para a página de login após o logout
header("Location: login.php");
exit();
?>
