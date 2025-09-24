<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado Etapas</title>
    <link rel="stylesheet" href="./assets/estilo.css">

</head>
<body>
    <a href="proceso_formulario_actividad.php">Añadir Actividad</a>
    <a href="proceso_formulario_etapas.php">Añadir Etapa</a>
    <a href="proceso_listado_actividades_admin.php">Listado  Actividades</a>
    <a href="./proceso_cerrar_sesion.php">Cerrar sesión</a>
    <a href="./proceso_vista_admin.php">Ir a panel de admin</a>

    <h1>Listado de Etapas</h1>
    <?php
        foreach ($arrayEtapas as $etapas){// Recorremos el array de etapas
            echo '<li>' . ($etapas['nombre']) . '<br>';// Mostramos el nombre de la etapa
        }
    ?>

</body>
</html>