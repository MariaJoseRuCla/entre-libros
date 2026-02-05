<?php

// Inicia sesión
session_start();
if(!isset($_SESSION['usuario_id'])) {
    header ("Location: login.php");
    exit();
}

// Se incluye la conexión a la base de datos
include ('conexion.php');

if(isset($_GET['id_libro'])) {
    $id_libro = $_GET['id_libro'];
} else {
    echo "ID del libro no proporcionado.";
    exit;
}

$id_libro = mysqli_real_escape_string($conexion, $id_libro);

// Se realiza la consulta para obtener las reseñas del libro con el id proporcionado
$sql_resenas = "SELECT r.id_resena, r.comentario, r.puntuacion FROM resenas r WHERE r.id_libro = $id_libro";

// Se ejecuta la consulta
$result_resenas = mysqli_query($conexion, $sql_resenas);

if (!$result_resenas) {
    // Si hay un error se muestra un mensaje 
    die("Error en la consulta SQL: " . mysqli_error($conexion));
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
    <title>Ver Reseñas</title>
    <link rel="stylesheet" href="css/ver_resena.css">
</head>
<body>
    <div class="contenedor-resenas">
    <h1>Reseñas del Libro</h1>

<?php

if(mysqli_num_rows($result_resenas) > 0) {
    echo "<table>
    <tr>
                <th>Comentario</th>
                <th>Puntuación</th>
                <th>Eliminar</th>
    </tr>";

    while ($row =mysqli_fetch_assoc($result_resenas)) {
        echo "<tr>
        <td>" . $row['comentario'] . "</td>
        <td>" . $row['puntuacion'] . "</td>
        <td>
            <form action='eliminar_resena.php' method='POST'>
            <input type='hidden' name='id_resena' value='" . $row['id_resena'] . "'>
            <input type='hidden' name='id_libro' value='$id_libro'>
            <button type='submit' name='eliminar_resena'>Eliminar reseña</button>
            </form>
        </td>
      </tr>";
    }
    echo "</table>";

}
else {
    echo "<p>No hay reseñas del libro. </p>";
}
?>

<br>
<a href="principal.php">
    <button type="button">Volver a la Página Principal</button>
</a>
</div>

</body>
</html>
