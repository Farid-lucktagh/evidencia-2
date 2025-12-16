<?php
/**
 * Cierre de sesión
 *
 * Destruye la sesión actual y redirige a la página de login.
 */
session_start();
session_destroy();
header("Location: ../login/login.html");
exit();
?>
