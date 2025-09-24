<?php
session_start();
require_once("controladores/cactividad.php");
require_once("controladores/calumnos.php");

$objActividad = new Cactividad();
$objAlumnos = new Calumnos();



// Obtener datos necesarios
$actividad = $objActividad->obtener_actividad_por_id();// Obtener la actividad por ID, se asume que el ID de la actividad está en la sesión o se pasa por GET
$alumnos = $objAlumnos->listar_alumnos_del_tutor();// Listar alumnos del tutor logueado


require_once("vistas/vista_formulario_inscribir_alumnos.php");

?>