<?php

require_once("./controladores/cusuarios.php");
$cusuarios = new Cusuarios();
$resultado = $cusuarios->autenticar_usuario();// Llamo al método autenticar_usuario de la clase Cusuarios para autenticar al usuario  que es el

if ($resultado === "A") {
    require_once("vistas/vista_admin.php");// Si el resultado es "A", se carga la vista del administrador
} elseif ($resultado === "P") {
    require_once("vistas/vista_profesor.php");// Si el resultado es "P", se carga la vista del profesor
} else {
    echo $resultado;
}
?>
