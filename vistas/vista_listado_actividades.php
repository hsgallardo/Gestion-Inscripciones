<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Actividades</title>
    <link rel="stylesheet" href="./assets/estilo.css">

</head>
<body>
    <h2>Actividades disponibles</h2>
    <a href="proceso_formulario_actividad.php">Añadir Actividad</a>
    <a href="proceso_formulario_etapas.php">Añadir Etapa</a>
    <a href="./proceso_cerrar_sesion.php">Cerrar sesión</a>
    <a href="./proceso_listado_etapas.php">Listado Etapas</a>
    <a href="./proceso_vista_admin.php">Ir a panel de admin</a>

    <?php
foreach ($arrayActividades as $actividad) {
    echo '<li>' . htmlspecialchars($actividad['nombre']) . ' ';
    echo '<a href="proceso_borrar_actividad.php?id=' . $actividad['idActividad'] . '" ';
    echo 'onclick="return confirm(\'¿Seguro que quieres borrar esta actividad?\');">Borrar</a> ';
    echo '<a href="./proceso_formulario_modificar_actividad.php?idactividad=' . $actividad['idActividad'] . '">Modificar</a>';
    echo '</li>';
}
?>

</body>
</html>
