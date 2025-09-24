<?php
require_once('controladores/cprofesores.php');
$objprofesores = new Cprofesores();

$mensaje = $objprofesores->registrar_profesor();// Llamo al método registrar_profesor de la clase Cprofesores para registrar un nuevo profesor

$profesores = $objprofesores->listar_profesores();// Llamo al método listar_profesores de la clase Cprofesores para obtener todos los profesores registrados

require_once('vistas/vista_formulario_profesores.php');
?>
