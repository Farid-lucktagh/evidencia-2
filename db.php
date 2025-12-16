<?php
/**
 * Proyecto Reto_M1 – Conexión y utilidades de sesión
 * 
 * Proporciona la conexión a MySQL mediante `mysqli` y funciones auxiliares
 * para gestionar la sesión y la autorización según el rol del usuario.
 * 
 * Seguridad de sesión:
 * - `session.cookie_httponly`: evita acceso a la cookie vía JavaScript.
 * - `session.use_only_cookies`: fuerza uso de cookies (no SID en URL).
 * - `session.cookie_secure`: activa `Secure` si el tráfico es HTTPS.
 */
$usuario = "root";
$password = "";
$servidor = "localhost"; 
$basededatos = "reto_m";
$conn = mysqli_connect($servidor, $usuario, $password, $basededatos) or
    die("Error de conexión: " . mysqli_connect_error());

ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Indica si el usuario autenticado tiene rol ADMIN.
 *
 * @return bool Verdadero si el rol actual es 'ADMIN'.
 */
function esAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'ADMIN';
}

/**
 * Indica si existe un usuario con sesión iniciada.
 *
 * @return bool Verdadero si la clave `id` está presente en la sesión.
 */
function estaLogueado() {
    return isset($_SESSION['id']);
}

/**
 * Verifica que la sesión contenga datos mínimos válidos.
 * Si no cumple, destruye la sesión y redirige a la pantalla de login.
 */
function verificarSesion() {
    if (!isset($_SESSION['id']) || !isset($_SESSION['correo']) || !isset($_SESSION['rol'])) {
        session_destroy();
        header("Location: /Reto_M1/login.html");
        exit();
    }
}

/**
 * Restringe acceso a usuarios con rol ADMIN.
 * Verifica sesión y redirige a login si el rol no corresponde.
 */
function verificarAdmin() {
    verificarSesion();
    if (!esAdmin()) {
        session_destroy();
        header("Location: /Reto_M1/login.html");
        exit();
    }
}

/**
 * Restringe acceso a usuarios con rol COMPRADOR.
 * Verifica sesión y redirige a login si el rol no corresponde.
 */
function verificarCliente() {
    verificarSesion();
    if ($_SESSION['rol'] !== 'COMPRADOR') {
        session_destroy();
        header("Location: /Reto_M1/login.html");
        exit();
    }
}
?>
 
