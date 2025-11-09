<?php
// --- LÓGICA DE MANEJO DE COOKIES ---

$nombre_cookie = "preferencia_usuario";
$tiempo_expiracion = time() + (86400 * 30); // 86400 segundos = 1 día. La cookie durará 30 días.

// 1. ESTABLECER LA COOKIE
// setcookie() debe llamarse ANTES de enviar cualquier salida al navegador (antes de cualquier HTML).
if (isset($_POST['establecer'])) {
    $valor = htmlspecialchars($_POST['valor_cookie']);

    // setcookie(nombre, valor, expiración, ruta, dominio, seguridad, httponly)
    if (setcookie($nombre_cookie, $valor, $tiempo_expiracion, "/")) {
        $mensaje = "Cookie '$nombre_cookie' establecida con el valor: <b>$valor</b>.";
    } else {
        $mensaje = "Error al establecer la cookie.";
    }
}

// 2. ELIMINAR LA COOKIE
if (isset($_POST['eliminar'])) {
    // Para eliminar una cookie, se llama a setcookie() con una fecha de expiración en el pasado.
    if (setcookie($nombre_cookie, "", time() - 3600, "/")) { // -3600 segundos (hace una hora)
        $mensaje = "Cookie '$nombre_cookie' eliminada.";
        // Limpiar el array $_COOKIE para reflejar el cambio inmediatamente
        unset($_COOKIE[$nombre_cookie]);
    } else {
        $mensaje = "Error al eliminar la cookie.";
    }
}

// 3. LEER LA COOKIE
// Las cookies se acceden a través del array superglobal $_COOKIE
$valor_leido = "No establecida";
if (isset($_COOKIE[$nombre_cookie])) {
    $valor_leido = htmlspecialchars($_COOKIE[$nombre_cookie]);
}

// --- FIN DE LA LÓGICA ---
?>
