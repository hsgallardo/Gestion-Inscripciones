<?php
require_once("controladores/calumnos.php");

$objAlumnos = new Calumnos();

$mensaje = $objAlumnos->inscribir_alumnos_actividad();// Llamo al método inscribir_alumnos_actividad de la clase Calumnos para inscribir alumnos a una actividad

require_once("vistas/mensaje_inscribir_alumnos.php");
?>
