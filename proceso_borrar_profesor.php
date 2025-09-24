<?php
require_once('controladores/cprofesores.php');
$objprofesores = new Cprofesores();

$mensaje = $objprofesores->borrar_usuario();// Llamo al método borrar_usuario de la clase Cprofesores para eliminar un profesor

$profesores = $objprofesores->listar_profesores();// Obtengo la lista actualizada de profesores después de la eliminación

require_once('vistas/vista_formulario_profesores.php');//
?>
