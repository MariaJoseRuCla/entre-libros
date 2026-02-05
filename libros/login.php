<?php
// Se utiliza para llamar al archivo que contiene la conexión a la base de datos
require 'conexion.php';

$mensaje_error = "";

// Se valida que el formulario ya se ha enviado
if (isset($_POST['login'])) {

    // Obtener los valores enviados por el formulario
    $usuario = $_POST['nombre_user'];
    $contrasena = $_POST['contrasena_user'];

    // Se consulta si el usuario existe en la base de datos
    $sql = "SELECT * FROM usuarios WHERE nombre_user = '$usuario'"; // Asegúrate que la tabla sea 'usuarios'
    $resultado = mysqli_query($conexion, $sql);

    // Se verifica si hubo un error en la consulta
    if (!$resultado) {
        die("Error en la consulta: " . mysqli_error($conexion));
    }

    // Si encontramos el usuario, verificamos la contraseña
    if (mysqli_num_rows($resultado) > 0) {
        // Se recupera la fila del usuario
        $usuario_db = mysqli_fetch_assoc($resultado);

        // Comparar la contraseña 
        if ($contrasena == $usuario_db['contrasena_user']) {
            // Contraseña correcta, iniciar sesión
            session_start();
            $_SESSION['usuario_id'] = $usuario_db['id_user']; // Usamos 'id_user' como clave primaria
            $_SESSION['nombre_user'] = $usuario_db['nombre_user'];

            // Se redirige a la página principal
            header("Location: principal.php");
            exit(); // Se termina la ejecución después de la redirección
        } else {
            // Si la contraseña es incorrecta
            $mensaje_error = "Contraseña incorrecta. Por favor, recuerda tu contraseña.";
        }
    } else {
        // Si el usuario no existe
        $mensaje_error = "El usuario no existe. Por favor, comprueba tu nombre de usuario.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Página de inicio de sesión</title>
    <link rel="stylesheet" href="css/login.css">
</head>
 
<body>

    <div class="contenedor-login">
        <h1>Entre libros</h1>

        <?php if (!empty($mensaje_error)) ?>
            <p style="color: red;"><?php echo $mensaje_error; ?></p>
        <php endif; ?>

    <!-- Formulario de inicio de sesión -->
    <form action="login.php" method="POST">
        <h2>Iniciar sesión</h2>

          <!-- Campo de entrada para el nombre de usuario -->
          <div>
            <label for="nombre_user">Nombre de usuario</label>
            <input type="text" name="nombre_user" id="nombre_user" placeholder="Nombre de usuario" required>
          </div>

          <!-- Campo de entrada para la contraseña -->
          <div>
            <label for="contrasena_user">Contraseña</label>
            <input type="password" name="contrasena_user" id="contrasena_user" placeholder="Contraseña" required>
          </div>

          <!-- Botón para enviar el formulario -->
          <button type="submit" name="login">Iniciar sesión</button>
        </form>

        <!-- Enlace para redirigir al formulario de registro -->
        <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>


 
</html>


