<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Actividades</title>
    <link rel="stylesheet" href="./assets/estilo.css">
</head>
<body>
    <h1>Listado de Actividades</h1>

    <ul>
        <?php
            foreach ($actividades as $actividad) {// Recorremos el array de actividades
                echo '<li>' . ($actividad['nombre']) // Mostramos el nombre de la actividad
                    . ' <a href="proceso_formulario_inscribir_alumnos.php?id=' . $actividad['idActividad'] . '">Inscribir</a></li>';// Enlace para inscribir alumnos en la actividad
            }
        ?>
    </ul>

</body>
</html>
