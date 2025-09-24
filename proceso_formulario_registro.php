<?php
require_once('controladores/cusuarios.php');
$objusuarios = new Cusuarios();
$mensaje = $objusuarios->registrar_admin();// Llamo al método registrar_admin de la clase Cusuarios para registrar un nuevo administrador
require_once('vistas/vista_comprobar_inicio_sesion.php');
?>