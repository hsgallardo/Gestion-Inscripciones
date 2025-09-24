<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Admin</title>
    <link rel="stylesheet" href="./assets/estilo.css">

</head>
<body>
    <?php
    if (isset($_COOKIE['ultima_actividad_nombre'])) {
        echo "<p>Última actividad añadida: " . ($_COOKIE['ultima_actividad_nombre']) . "</p>";
    }
    ?>

    <h1>Bienvenido, administrador</h1>
    <a href="./proceso_cerrar_sesion.php">Cerrar sesión</a>
    <p>Contenido exclusivo para administradores.</p>
    
    <ul>
        <li><a href="./proceso_listado_etapas.php">Etapas</a></li>
        <li><a href="./proceso_listado_actividades_admin.php">Actividades</a></li>
        <li><a href="./gestion_profesores.php">Profesores</a></li>
    </ul>
</body>
</html>