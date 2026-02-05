<?php
// Se incluye el archivo de conexión a la base de datos
include('conexion.php');

// Se inicia sesión para acceder a las variables de sesión
session_start();

// Verifico si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {  
    // Si no está logueado el usuario, se redirige a la página de login
    header("Location: login.php");
    exit();
}

// Obtener el id del libro desde la URL
$id_libro = $_GET['id_libro'];

// Se comprueba el formulario para añadir una reseña ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_resena'])) {
    // Obtener los datos del formulario
    $comentario = $_POST['comentario'];
    $puntuacion = $_POST['puntuacion'];
    $id_user = $_SESSION['usuario_id'];  

    // Añadir la reseña en la base de datos, asociando la reseña con el usuario y el libro
    $sql = "INSERT INTO resenas (id_libro, id_user, comentario, puntuacion) 
            VALUES ('$id_libro', '$id_user', '$comentario', '$puntuacion')";

    if ($conexion->query($sql) === TRUE) {
        header("Location: principal.php");
        exit(); 
    }            
        
}

// Consultar los detalles del libro 
$sql_libro = "SELECT * FROM libros WHERE id_libro = $id_libro";
$result_libro = $conexion->query($sql_libro);
$libro = $result_libro->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir Reseña</title>
    <link rel="stylesheet" href="css/añadir_resena.css">
</head>
<body>

<div class="contenedor-resena">
    <h1>Añadir una Reseña para "<?php echo $libro['titulo']; ?>"</h1>

    <!-- Formulario para añadir una reseña -->
    <form method="post">
        <div>
        <label for= "comentario">Comentario:</label>
        <textarea name="comentario" id="comentario" required></textarea>
        </div>

        <div>
        <label for="puntuacion">Puntuación (1-5):</label>
        <input type="number" name="puntuacion" id="puntuacion" min="1" max="5" required>
        </div>

        <div>
            <input type="submit" name="add_resena" value="Añadir reseña">
        </div>
</form>

</div>

</body>
</html>



