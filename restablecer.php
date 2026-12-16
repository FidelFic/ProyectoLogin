<?php
require_once 'config/conexion.php';//Carga la conexión a la base de datos

$mensaje = "";
$tipo_mensaje = "";
// Verifica si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email            = trim($_POST['email']);
    $nueva_password   = trim($_POST['password']);
// Verifica si los campos no están vacíos
    if (!empty($email) && !empty($nueva_password)) {
        // Generar un nuevo hash para la nueva contraseña
        $nuevo_hash = password_hash($nueva_password, PASSWORD_DEFAULT);// actualiza la contraseña del usuario en la base de datos utilizando el correo electrónico proporcionado

        $sql = "UPDATE usuarios SET contrasena = :password WHERE correo= :email";// Prepara la consulta SQL para actualizar la contraseña del usuario
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':password' => $nuevo_hash,
            ':email'    => $email
        ]);
        // Verifica si la actualización afectó alguna fila (es decir, si el correo electrónico existe en la base de datos)
        if ($stmt->rowCount() > 0) {
            $mensaje = "Contraseña actualizada correctamente. <a href='index.php'>Iniciar Sesión</a>";
            $tipo_mensaje = "exito";
        } else {
            $mensaje = "No se encontró ningún usuario con ese correo electrónico.";// El correo electrónico proporcionado no coincide con ningún usuario registrado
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
