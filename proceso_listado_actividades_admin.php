<?php
require_once("controladores/cactividad.php");
$objActividad = new Cactividad();

$arrayActividades = $objActividad->listar_actividades();// Llamo al método listar_actividades de la clase Cactividad para obtener todas las actividades
require_once("vistas/vista_listado_actividades.php");

?>