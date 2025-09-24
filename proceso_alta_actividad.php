<?php
// Este archivo procesa el formulario de alta de actividad

require_once("controladores/cactividad.php"); // Incluye la clase cactividad para usar sus métodos
$objActividad = new Cactividad(); // Crea un objeto de la clase Cactividad

// Ejecuta el método alta_actividad y captura el mensaje de resultado
$mensaje = $objActividad->alta_actividad();

// Incluye la vista que muestra el mensaje de éxito o error al usuario
require_once("vistas/mensaje_actividad.php");
?>
