<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta Actividad</title>
    <link rel="stylesheet" href="./assets/estilo.css">

</head>
<body>

<a href="./proceso_formulario_etapas.php">Nueva Etapa</a><br>
<a href="./proceso_listado_etapas.php">Listado Etapas</a><br>
<a href="proceso_listado_actividades_admin.php">Listado  Actividades</a>
<a href="./proceso_cerrar_sesion.php">Cerrar sesión</a>
<a href="./proceso_vista_admin.php">Ir a panel de admin</a>

<h2>Registro Alta Actividad</h2>

<form action="./proceso_alta_actividad.php" method="post">

    <input type="text" name="nombreActividad" placeholder="Nombre de la Actividad" ><br><br>

    <?php
        // Si hay etapas disponibles, muestra un checkbox por cada una
        if (!empty($arrayEtapas)) {
            foreach ($arrayEtapas as $etapa) {
                echo '<input type="checkbox" name="etapa[]" value="' . $etapa['idEtapa'] . '"> ' . ($etapa['nombre']) . '<br>';
            }
        } else {
            // Si no hay etapas, muestra un mensaje
            echo '<p>No hay etapas disponibles</p>';
        }
    ?>
    <br>

    <label for="maximo">Número máximo de participantes</label><br>
    <input type="number" name="maximo"><br><br>

    <input type="submit" value="Enviar">
</form>

</body>
</html>
