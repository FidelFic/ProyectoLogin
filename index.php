<?php
// Inicio de sesión
session_start();
require_once 'config/conexion.php';

$mensaje = "";
// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    //
    if (!empty($usuario) && !empty($password)) {
        $sql = "SELECT * FROM usuarios WHERE nombre=:usuario";// consulta SQL para obtener el usuario por nombre
        $stmt = $conexion->prepare($sql);// Prepara la consulta SQL
        $stmt->execute([':usuario' => $usuario]);// Ejecuta la consulta SQL con el valor proporcionado
        $usuario_db = $stmt->fetch(PDO::FETCH_ASSOC);// Obtiene los datos del usuario de la base de datos

        // Verificación del hash cifrado con la contraseña ingresada
        if ($usuario_db && password_verify($password, $usuario_db['contrasena'])) {
            $_SESSION['usuario_id'] = $usuario_db['id'];// Almacena el ID del usuario en la sesión
            $_SESSION['usuario']    = $usuario_db['nombre'];// Almacena el nombre del usuario en la sesión
            header("Location: panel.php");// Si los datos de inicio son correctos redirige al usuario al panel después de iniciar sesión
            exit;
        } else {
            $mensaje = "Usuario o contraseña incorrectos.";
        }
    } else {
        $mensaje = "Complete todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor-form">
        <h2>Iniciar Sesión</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje error"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="campo">
                <label>Usuario</label>
                <input type="text" name="usuario" required>
            </div>
            <div class="campo">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Ingresar</button>
        </form>
        <div class="enlaces">
            <a href="registro.php">Crear Usuario</a> | 
           // <a href="restablecer.php">¿Olvidaste tu contraseña?</a>
        </div>
    </div>
</body>
</html>
