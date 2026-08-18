<?php
session_start();

// Elimina todas las variables de sesión
$_SESSION = [];

// Destruye la sesión
session_destroy();

// Redirige al inicio (puedes cambiar a login.php si lo prefieres)
header("Location: index.php");
exit;
?>