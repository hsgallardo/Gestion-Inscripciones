<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta Etapa</title>
    <link rel="stylesheet" href="./assets/estilo.css">

</head>
<body>
    <a href="./proceso_formulario_actividad.php">Añadir Actividad</a>
    <a href="proceso_listado_actividades_admin.php">Listado  Actividades</a>
    <a href="./proceso_listado_etapas.php">Listado Etapas</a>
    <a href="./proceso_cerrar_sesion.php">Cerrar sesión</a>
    <a href="./proceso_vista_admin.php">Ir a panel de admin</a>
    <h2>Registro de Nueva Etapa</h2>
    
    <form action="./proceso_alta_etapas.php" method="post">
        <input type="text" name="nombreEtapa" placeholder="Nombre de la Etapa" >
        <input type="submit" value="Enviar">
    </form>

</body>
</html>
