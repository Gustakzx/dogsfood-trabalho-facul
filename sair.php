<?php
session_start();
session_destroy(); // Limpa todos os dados da sessão
header("Location: index.php"); // Manda de volta para a home
exit;
?>