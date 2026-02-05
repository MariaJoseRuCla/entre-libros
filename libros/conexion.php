<?php
// He definido los parámetros de conexión de la base de datos
$servidor = "localhost"; // servidor de la base de datos
$usuario = "root"; // usuario de la base de datos
$contraseña = ""; // contraseña 
$base_de_datos = "proyectobase"; // nombre de la base de datos

// He creado la conexión a la base de datos utilizando la función mysqli_connect
$conexion = mysqli_connect($servidor, $usuario, $contraseña, $base_de_datos);

// Verifico si la conexión fue exitosa
if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error()); // Si la conexión falla, se muestra un mensaje de error y se termina la ejecución del script
}

// Si la conexión es exitosa, continúa ejecutándose 

// Nota: cerramos la conexión a la base de datos utilizando la función mysqli_close
// mysqli_close($conexion);
?>

