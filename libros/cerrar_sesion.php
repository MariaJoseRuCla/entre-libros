<?php 
session_start();

session_unset();

session_destroy();

// Se redirige al usuario a la página donde se inicia sesión
header('Location: login.php');
exit();
?>