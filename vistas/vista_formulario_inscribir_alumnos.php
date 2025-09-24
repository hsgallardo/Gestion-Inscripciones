<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscribir alumnos en actividad</title>
    <link rel="stylesheet" href="./assets/estilo.css">
</head>
<body>
    <h3>Inscribir alumnos en la actividad</h3>


    <?php
        // Definir $maxAlumnos ANTES de usarlo, Sirve para determinar cuántos selects de alumnos debe mostrar el formulario
        $maxAlumnos = 1;
        if (isset($actividad['max_al_clases'])) {// Verifica si existe la clave
            $maxAlumnos = $actividad['max_al_clases'];// Asigna el valor de max_al_clases
        }
    ?>

    <form action="proceso_inscribir_alumnos.php" method="post">

        <input type="hidden" name="idActividad" value="<?= $actividad['idActividad']; ?>"><!-- Obtiene el id de la actividad desde el formulario -->
        <input type="hidden" name="numSelects" value="<?= $maxAlumnos ?>"><!-- Número de selects que se espera, se usa para validar que se haya seleccionado un alumno en todos los campos -->

        <label>Nombre de la actividad:</label>
        <input type="text" name="nombre" readonly value="<?= ($actividad['nombre']) ?>"><!-- Muestra el nombre de la actividad, readonly para que no se pueda modificar -->
        <br><br>

        <?php
            for ($i = 0; $i < $maxAlumnos; $i++) {// Repite el bloque de código $maxAlumnos veces
                echo '<label>Alumno ' . ($i + 1) . ':</label>';// Muestra el número del alumno
                echo '<select name="idAlumnos[]">';// Crea un select para seleccionar el alumno, el nombre del campo es un array para poder enviar varios valores
                echo '<option value="" selected disabled>- Selecciona -</option>';// Opción por defecto para que el usuario seleccione un alumno
                foreach ($alumnos as $alumno) {// Recorre el array de alumnos
                    echo '<option value="' . $alumno['idAlumno'] . '">' . ($alumno['nombre']) . '</option>';// Muestra el nombre del alumno en el select
                }
                echo '</select><br><br>';
            }
        ?>

        <input type="submit" value="Inscribir">
    </form>

  
</body>
</html>