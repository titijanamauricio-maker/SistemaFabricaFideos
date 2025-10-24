<?php
session_start();

// Registrar el cierre de sesión
if (isset($_SESSION['usuario_nombre'])) {
    error_log("Usuario " . $_SESSION['usuario_nombre'] . " cerró sesión desde " . $_SERVER['REMOTE_ADDR']);
}

// Destruir todas las variables de sesión
$_SESSION = array();

// Si se desea destruir la sesión completamente, borre también la cookie de sesión.
// Nota: ¡Esto destruirá la sesión, y no la información de la sesión!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalmente, destruir la sesión.
session_destroy();

// Redirigir a la página de login con mensaje de éxito
header("Location: ../../login.php?success=Has cerrado sesión correctamente");
exit();
?>