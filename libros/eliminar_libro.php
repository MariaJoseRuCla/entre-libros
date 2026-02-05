<?php
// Iniciar sesión
session_start();

// Se verifica si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Se incluye la conexión a la base de datos
include('conexion.php');

// Se verifica si el parámetro id_libro está presente en la URL
if (isset($_GET['id_libro'])) {
    $id_libro = $_GET['id_libro'];
    $id_user = $_SESSION['usuario_id'];

    // Se valida que el libro pertenece al usuario
    $sql_check = "SELECT * FROM libros WHERE id_libro = $id_libro AND id_user = $id_user";
    $result_check = mysqli_query($conexion, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {
        // El libro existe y pertenece al usuario, se procede con la eliminación
        $sql_delete = "DELETE FROM libros WHERE id_libro = $id_libro";
        if (mysqli_query($conexion, $sql_delete)) {
            // Se redirige a la página principal después de eliminar el libro
            header("Location: principal.php");
            exit();
        } else {
            echo "Error al eliminar el libro.";
        }
    } else {
        echo "Este libro no existe o no te pertenece.";
    }
} else {
    echo "No se ha proporcionado un id_libro.";
}
?>
