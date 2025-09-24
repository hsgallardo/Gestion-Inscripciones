<?php

session_start();

require_once("controladores/cprofesores.php");
$objProfesores = new Cprofesores();

if (isset($_SESSION['idUsuario'])) {// Verifica si el usuario ha iniciado sesión
    $mensaje = $objProfesores->actualizar_profesor();// Llama al método actualizar_profesor de la clase Cprofesores para actualizar los datos del profesor
    require_once("vistas/mensaje_datos_profesor.php");// Muestra el mensaje de éxito o error al usuario

} else {
    echo "Acceso no autorizado.";
}
?>