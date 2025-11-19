<?php
// Inicia la sesión para poder manipular las variables de sesión
session_start();

// Elimina todas las variables de sesión actuales
session_unset();

// Destruye la sesión, eliminando también la información de sesión del servidor
session_destroy();

// Redirige al usuario a la página de inicio después de cerrar sesión
header("Location: index.php");
exit; // Asegura que no se ejecute más código después de la redirección
?>
