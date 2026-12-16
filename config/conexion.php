<?php 
$host= "localhost"; //Servidor Local
$dbuser= "root";  //Usuario root
$dbpass= "";  //De forma predeterminada el usuario root no tiene contraseña, esta vacia
$dbname= "dblogin"; //Nombre de la Base de Datos creada


try 
{
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $dbuser, $dbpass);// Crea una nueva conexión PDO a la base de datos MySQL utilizando los parámetros proporcionados
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "¡Conexión exitosa a la base de datos!";
} 
catch (PDOException $e)
 {
    die("Error de conexión a Base de Datos: " . $e->getMessage());
}
?>



