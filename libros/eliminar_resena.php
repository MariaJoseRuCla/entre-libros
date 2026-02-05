<?php

// Iniciar sesión
session_start();

// Se verifica si el usuario ha iniciado sesión, si no, se redirige al login
if(!isset($_SESSION['usuario_id'])) {
    header ("Location: login.php");
    exit();
}

// Se incluye la conexión a la base de datos
include('conexion.php');

if(isset($_POST['id_resena']) && isset($_POST['id_libro'])) {
    $id_resena = $_POST['id_resena'];
    $id_libro = $_POST['id_libro'];

    $id_resena = mysqli_real_escape_string($conexion, $id_resena);
    $id_libro = mysqli_real_escape_string($conexion, $id_libro);

    $sql_eliminar_resena = "DELETE FROM resenas WHERE id_resena = $id_resena";

    if(mysqli_query($conexion, $sql_eliminar_resena)) {
        header("Location: ver_resena.php?id_libro=" . $id_libro);
        exit();
    } else {
       header("Location: ver_resena.php?id_libro=" . $id_libro);
       exit();
    }
}else {
        header("Location: ver_resena.php?id_libro=" . $id_libro);
        exit();
    }
    

?>