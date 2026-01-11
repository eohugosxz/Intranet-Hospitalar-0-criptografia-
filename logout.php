<?php

session_start();

// Remove todas as variáveis de sessão

session_unset();

// Destroi a sessão

session_destroy();

// Redireciona de volta para o login

header("Location: index.php");

exit();

?>