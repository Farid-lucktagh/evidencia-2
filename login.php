<?php
/**
 * Inicio de sesión de usuarios
 *
 * Valida credenciales enviadas por POST, verifica el hash de contraseña y
 * crea la sesión con datos mínimos del usuario. Redirige según el rol.
 */
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Entrada desde el formulario de login
    $correo = $_POST['correo'];
    $password = $_POST['contrasena'];

    // Consulta segura con parámetro para evitar inyección SQL
    $sql = "SELECT id AS id, nombre, correo, `contraseña` AS contrasena, rol AS rol FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        // Comparación de contraseña con hash almacenado
        if (password_verify($password, $row['contrasena'])) {
            // Datos mínimos de sesión
            $_SESSION['id'] = $row['id'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['correo'] = $row['correo'];
            $_SESSION['rol'] = $row['rol'];

            // Enrutamiento por rol
            if ($row['rol'] === 'ADMIN') {
                header('Location: admin/index.php');
            } else {
                header('Location: cliente/index.php');
            }
            exit();
        } else {
            // Error de autenticación: contraseña incorrecta
            echo "<script>
                alert('Contraseña incorrecta');
                window.location.href = '../login/login.html';
            </script>";
            exit();
        }
    } else {
        // Usuario no existe
        echo "<script>
            alert('Usuario no encontrado');
            window.location.href = '../login/login.html';
        </script>";
        exit();
    }
    
    $stmt->close();
} else {
    // Acceso directo: redirigir a la página de login
    header('Location: ../login/login.html');
    exit();
}
?>
