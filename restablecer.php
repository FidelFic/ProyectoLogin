<?php
require_once 'config/conexion.php';

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email            = trim($_POST['email']);
    $nueva_password   = trim($_POST['password']);

    if (!empty($email) && !empty($nueva_password)) {
        // Generar un nuevo hash para la nueva contraseña
        $nuevo_hash = password_hash($nueva_password, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET contrasena = :password WHERE correo= :email";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':password' => $nuevo_hash,
            ':email'    => $email
        ]);

        if ($stmt->rowCount() > 0) {
            $mensaje = "Contraseña actualizada correctamente. <a href='index.php'>Iniciar Sesión</a>";
            $tipo_mensaje = "exito";
        } else {
            $mensaje = "No se encontró ningún usuario con ese correo electrónico.";
            $tipo_mensaje = "error";
        }
    } else {
        $mensaje = "Complete todos los campos.";
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor-form">
        <h2>Restablecer Clave</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <form action="restablecer.php" method="POST">
            <div class="campo">
                <label>Correo Registrado</label>
                <input type="email" name="email" required>
            </div>
            <div class="campo">
                <label>Nueva Contraseña</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Actualizar Contraseña</button>
        </form>
        <div class="enlaces">
            <a href="index.php">Volver al Inicio de Sesión</a>
        </div>
    </div>
</body>
</html>
