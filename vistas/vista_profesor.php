<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Profesor</title>
    <link rel="stylesheet" href="./assets/estilo.css">

</head>
<body>
    <?php
    if (isset($_COOKIE['ultima_actividad_nombre'])) {
        echo "<p>Última actividad añadida: " . htmlspecialchars($_COOKIE['ultima_actividad_nombre']) . "</p>";
    }
    ?>
    <h1>Bienvenido, profesor</h1>
    <a href="./proceso_cerrar_sesion.php">Cerrar sesión</a>

    <p>Contenido exclusivo para profesores.</p>
    <ul>

        <li><a href="./proceso_listado_actividades.php">Inscribir alumnos a Actividades</a></li>
        <li><a href="./proceso_formulario_cambiar_datos_profesor.php">Cambiar datos profesor</a></li>
        
    </ul>
</body>
</html>