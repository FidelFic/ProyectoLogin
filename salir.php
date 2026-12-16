// Salir
<?php
// Inicia la sesión para poder cerrarla
session_start();
session_unset();
session_destroy();
// Muestra al usuario la página de inicio de sesión después de cerrar sesión
header("Location: index.php");
exit;
?>
