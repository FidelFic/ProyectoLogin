<?php
require_once 'config/conexion.php';//Carga la conexión a la base de datos

$mensaje = "";
$tipo_mensaje = "";
// Verifica si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $usuario  = trim($_POST['nombre']);
    $email    = trim($_POST['correo']);
    $password = trim($_POST['contrasena']);
//Verifica si los campos no están vacíos
    if (!empty($usuario) && !empty($email) && !empty($password))
    {
        // Encriptación de la contraseña con la función password_hash nativa de PHP, utilizando el algoritmo bcrypt
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        try 
        {
            $sql = "INSERT INTO usuarios (nombre, correo, contrasena) VALUES (:nombre, :correo, :contrasena)";
            $stmt = $conexion->prepare($sql);// Prepara la consulta SQL para insertar un nuevo usuario
            $stmt->execute([
                ':nombre'  => $usuario,
                ':correo'    => $email,
                ':contrasena' => $password_hashed
            ]);// Ejecuta la consulta SQL con los valores proporcionados

            $mensaje = "Usuario registrado con éxito. <a href='index.php'>Iniciar Sesión</a>";
            $tipo_mensaje = "exito";
        } 
        catch (PDOException $e) // Captura cualquier error de la base de datos, como un intento de registrar un usuario o correo electrónico que ya existe
        {
            $mensaje = "El usuario o correo electrónico ya se encuentra registrado.";
            $tipo_mensaje = "error";
        }
    } 
    else 
    {
        $mensaje = "Por favor complete todos los campos.";
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor-form">
        <h2>Crear Cuenta</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        
        <form action="registro.php" method="POST">
            <div class="campo">
                <label>Nombre de Usuario</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="campo">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" required>
            </div>
            <div class="campo">
                <label>Contraseña</label>
                <input type="password" name="contrasena" required>
            </div>
            <button type="submit">Registrar</button>
        </form>
        <div class="enlaces">
            <a href="index.php">¿Ya tienes cuenta? Inicia Sesión</a>
        </div>
    </div>
</body>
</html>
