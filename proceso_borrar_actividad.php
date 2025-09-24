<?php
    require_once("controladores/cactividad.php"); // Incluimos el controlador de actividades
    $objActividad = new Cactividad(); // Creamos un objeto de la clase Cactividad
    $mensaje =$objActividad->borrar_actividad(); // Llamamos al método borrar_actividad con el ID pasado por GET
    require_once("vistas/borrar_actividad.php"); // Redirigimos a la vista de listado de actividades
?>