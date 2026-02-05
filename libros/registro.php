<?php

// Se utiliza para llamar al archivo que contiene la conexión a la base de datos
require 'conexion.php';

$error_mensaje = '';

// Se valida el formulario 
if (isset($_POST['registro'])) {

    // Se obtienen los valores enviados por el formulario
    $usuario = $_POST['nombre_user'];
    $contrasena = $_POST['contrasena_user'];
    $correo = $_POST['correo_user'];

    // Se valida la longitud de los campos
    if (strlen($usuario) <8 || strlen($usuario) > 40) {
      // Si el nombre de el usuario no tiene entre 8 y 40 caracteres, se aigna un mensaje de error
      $error_mensaje = "El nombre de usuario debe tener entre 8 y 40 caracteres.";
    }

    if (strlen($contrasena) < 8 || strlen($contrasena) > 40) {
      // Si la contraseña no tiene entre 8 y 40 caracteres, se asigna un mensaje de error
      $error_mensaje = "La contraseña debe tener entre 8 y 40 caracteres.";
    }

    if (strlen($correo) > 100) {
       // Si el correo tiene más de 100 caracteres, se asigna un mensaje de error
      $error_mensaje = "El correo no puede tener más de 100 caracteres.";
    }

    // Se valida si el usuario ya está registrado
    if (empty($error_mensaje)) {
      $sql_comprobar_usuario = "SELECT * FROM usuarios WHERE nombre_user = '$usuario'";
      $resultado_comprobar_usuario = mysqli_query($conexion, $sql_comprobar_usuario);

      if (mysqli_num_rows($resultado_comprobar_usuario) > 0) {
        $error_mensaje ="El nombre de usuario ya está registrado. Por favor, elige otro nombre.";
      }

       // Se valida si el correo ya está registrado
       if (empty($error_mensaje)) {
        $sql_comprobar_correo = "SELECT * FROM usuarios WHERE correo_user = '$correo'";
        $resultado_comprobar_correo = mysqli_query($conexion, $sql_comprobar_correo);

        if (mysqli_num_rows($resultado_comprobar_correo) > 0) {
          $error_mensaje = "Este correo ya está registrado. Intenta con otro.";
        }
       }

       // Si no hay errores, insertamos el nuevo usuario
       if (empty($error_mensaje)) {
      // Se insertan los datos en la base de datos sin cifrar la contraseña
        $sql = "INSERT INTO usuarios (nombre_user, contrasena_user, correo_user) VALUES ('$usuario', '$contrasena', '$correo')";
        $resultado = mysqli_query($conexion, $sql);

        
        if ($resultado) {
          // Si la inserción es correcta, se redirige a la página principal 
          header("Location: principal.php"); 
          exit();

       // Termina la ejecución del script después de la redirección
        } else {
            // Inserción fallida
            $error_mensaje = "¡No se puede insertar la información! Por favor, inténtalo otra vez.";
            
        }

    }
    }
  }
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Página de registro</title>
  <link rel="stylesheet" href="css/registro.css">
</head>

<body>
  <div class="contenedor-registro">
    <h1>Regístrate</h1>

    <!-- Formulario de registro -->
        <form action="registro.php" method="POST">
        
        <!-- Campo de entrada para el nombre de usuario -->
        <div>
          <label for="nombre_user">Nombre de usuario:</label>
          <input type="text" name="nombre_user" id="nombre_user" placeholder="Nombre de usuario" required>
          </div>

        <!-- Campo de entrada para la contraseña -->
          <div>
          <label for="contrasena_user">Contraseña:</label>
          <input type="password" name="contrasena_user" id="contrasena_user" placeholder="Contraseña" required>
          </div>

		  <!-- Campo de entrada para el correo -->
          <div>
            <label for="correo_user">Correo:</label>
            <input type="email" name="correo_user" id="correo_user" placeholder="Correo" required>
          </div>

      <!-- Botón para enviar el formulario de registro -->
          <button type="submit" name="registro">Registrarse</button>
          </form>

          <?php if (!empty($error_mensaje)): ?>
             <div class="error-mensaje" style="color: red";>
              <?php echo $error_mensaje; ?>
            </div>
          <?php endif; ?>

        <!-- Enlace para redirigir al formulario de inicio de sesión -->
        <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>


</body>
</html>

