<?php
session_start(); //  Siempre al principio, antes de cualquier salida HTML

require_once("controladores/cprofesores.php");

$objProfesores = new Cprofesores();

//  Comprobamos si hay sesión iniciada
if (isset($_SESSION['idUsuario'])) {// Verifica si el usuario ha iniciado sesión
    $idProfesor = $_SESSION['idUsuario']; // Usamos el id del profesor logueado

    // Obtenemos los datos del profesor
    $profesor = $objProfesores->obtener_profesor_por_id($idProfesor);

    // Cargamos la vista con el formulario, enviando los datos del profesor
    require_once("vistas/vista_formulario_cambiar_datos_profesor.php");

} else {
    echo "Acceso no autorizado.";
}
?>
