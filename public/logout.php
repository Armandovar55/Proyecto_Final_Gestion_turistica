<?php
session_start();

// Elimina todas las variables de sesión
$_SESSION = [];

// Destruye la sesión
session_destroy();

// Redirige al inicio (index.php) o al login  con mensaje flotante
header("Location: index.php?logout=success");
exit;
?>