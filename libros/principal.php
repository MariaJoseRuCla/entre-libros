<?php

// Inicia sesión
session_start();  

// Si no está logueado, se redirige al login
if (!isset($_SESSION['usuario_id'])) {  
    header("Location: login.php");
    exit();
}

// Se incluye la conexión a la base de datos
include('conexion.php');  

// Se comprueba si se ha enviado el formulario para añadir un libro 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_libro'])) {
    // Se obtienen los datos del formulario
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $genero = $_POST['genero'];
    $estado = $_POST['estado'];
    $usuario_id = $_SESSION['usuario_id'];  

    // Se añade el libro en la base de datos
    $sql = "INSERT INTO libros (titulo, autor, genero, estado, id_user) VALUES ('$titulo', '$autor', '$genero', '$estado', '$usuario_id')";

    if (mysqli_query($conexion, $sql)) {
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
    }
}

// Se consultan los libros pendientes del usuario logueado
$sql_libros_pendientes = "SELECT * FROM libros WHERE id_user = " . $_SESSION['usuario_id'] . " AND estado = 'pendiente'";
$result_libros_pendientes = mysqli_query($conexion, $sql_libros_pendientes);

// Se consultan los libros leídos del usuario logueado
$sql_libros_leidos = "SELECT * FROM libros WHERE id_user = " . $_SESSION['usuario_id'] . " AND estado = 'leído'";
$result_libros_leidos = mysqli_query($conexion, $sql_libros_leidos);

// Se verifica si hay un error en las consultas
if (!$result_libros_pendientes || !$result_libros_leidos) {
    die("Error al realizar la consulta: " . mysqli_error($conexion));
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Entre libros</title>
    <link rel="stylesheet" href="css/principal.css">
</head>
<body>

    <div class="contenedor">
        <h1>¡Bienvenid@, <?php echo $_SESSION['nombre_user']; ?>!</h1>

    <h3>Añadir un nuevo libro</h3>
        <form method="POST">
            <label for="titulo">Título:</label>
            <input type="text" name="titulo" id="titulo" required>

            <label for="autor">Autor:</label>
            <input type="text" name="autor" id="autor" required>

            <label for="genero">Género</label>
            <input type="text" name="genero" id="genero" required>
   
            <label for="estado">Estado:</label>
            <select name="estado" id="estado">
                <option value="pendiente">Pendiente de leer</option>
                <option value="leído">Leído</option>
            </select>

            <input type="submit" name="add_libro" value="Añadir libro">
        </form>


    <hr>

    <h2>Mis Libros Pendientes</h2>

    <?php

    // Se muestran los libros pendientes del usuario logueado
    if (mysqli_num_rows($result_libros_pendientes) > 0) {
        echo "<table>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Género</th>
                <th>Opciones</th>
            </tr>";

    while ($row = mysqli_fetch_assoc($result_libros_pendientes)) {
        echo "<tr>
                <td>" . $row['titulo'] . "</td>
                <td>" . $row['autor'] . "</td>
                <td>" . $row['genero'] . "</td>
                <td>
                    <a href='eliminar_libro.php?id_libro=" . $row['id_libro'] . "'>Eliminar libro</a>
                </td>
              </tr>";
    }
        echo "</table>";
}   else {
        echo "<p>No tienes libros pendientes de leer en tu biblioteca.</p>";
}
?>

<hr>
<h2> Mis Libros Leídos</h2>
<?php

// Se muestran los libros leídos del usuario logueado 
if (mysqli_num_rows($result_libros_leidos) > 0) {
    echo "<table>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Género</th>
                <th>Opciones</th>
            </tr>";

    while ($row = mysqli_fetch_assoc($result_libros_leidos)) {
        echo "<tr>
                <td>" . $row['titulo'] . "</td>
                <td>" . $row['autor'] . "</td>
                <td>" . $row['genero'] . "</td>
                <td>
                    <a href='añadir_resena.php?id_libro=" . $row['id_libro'] . "'>Añadir Reseña</a> | 
                    <a href='ver_resena.php?id_libro=" . $row['id_libro'] . "'>Ver Reseña</a> |
                    <a href='eliminar_libro.php?id_libro=" . $row['id_libro'] . "'>Eliminar libro</a>
                </td>
              </tr>";
    }
    echo "</table>"; 
}
else {
    echo "<p>No tiene libros leídos.</p>";

}
?>
<a href="cerrar_sesion.php" class="logout">Cerrar sesión</a>
</div>

</body>
</html>






