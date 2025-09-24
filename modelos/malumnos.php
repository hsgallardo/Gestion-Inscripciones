<?php
class Malumnos {
    private $conexion;

    public function __construct() {
        require_once("conexion.php"); 
        $this->conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // <-- Añade esta línea
    }


    // Inscribe múltiples alumnos a una actividad dada
    public function inscribir_alumnos_actividad($idActividad, $idAlumnos) {
        try {
            foreach ($idAlumnos as $idAlumno) {
                if ($idAlumno) {
                    $sql = "INSERT INTO inscripciones (idAlumno, idActividad) VALUES ($idAlumno, $idActividad)";
                    $resultado = $this->conexion->query($sql);
                    if (!$resultado) {
                        // Si ocurre un error distinto a duplicado, lanza excepción
                        if ($this->conexion->errno != 1062) {
                            return "Error al inscribir alumnos.";
                        }
                        // Si es duplicado, simplemente continúa con el siguiente alumno
                    }
                }
            }
            return "Alumnos inscritos correctamente en la actividad.";
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) { // Clave duplicada
                return "Algún alumno ya estaba inscrito en la actividad.";
            } else {
                return "Error al inscribir alumnos.";
            }
        }
    }

    // Lista todos los alumnos asociados al tutor identificado por $idTutor
    public function listar_alumnos_del_tutor($idTutor) {
        // Hace JOIN entre alumnos y clases para filtrar por tutor
        $sql = "SELECT a.idAlumno, a.nombre
                FROM alumnos a
                INNER JOIN clases c ON a.idClase = c.idClase
                WHERE c.idTutor = $idTutor";
        $resultado = $this->conexion->query($sql);

        $alumnos = [];
        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                $alumnos[] = $fila;
            }
        }
        return $alumnos; 
    }
}
?>
