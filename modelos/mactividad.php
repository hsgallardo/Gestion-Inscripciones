<?php
class Mactividad {
    private $conexion;

    public function __construct() {
        require_once 'conexion.php'; 
        // Configura mysqli para lanzar excepciones en caso de error para try/catch
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
    }

    // Método para registrar una nueva actividad con sus etapas y máximo de participantes
    public function alta_actividad($nombreActividad, $etapas, $maximo) {
        try {
            // Inserta una nueva actividad con nombre y máximo permitido
            $sql = "INSERT INTO actividades (nombre, max_al_clases) VALUES ('$nombreActividad', $maximo)";
            $resultado = $this->conexion->query($sql);

            if ($resultado) {
                // Obtiene el id de la actividad recién insertada
                $idActividad = $this->conexion->insert_id;

                // Inserta la relación entre la actividad y cada etapa
                foreach ($etapas as $etapa) { // Recorre cada etapa y la inserta en la tabla actividades_etapas
                    $sql = "INSERT INTO actividades_etapas (idActividad, idEtapa) VALUES ($idActividad, $etapa)";
                    $this->conexion->query($sql);
                }
                return "Actividad registrada correctamente.";
            } else {
                return "Error al registrar actividad.";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) { //Validación de clave duplicada
                return "La actividad ya existe";
            } else {
                return "Error al registrar la actividad";
            }
        }
    }

    // Método para listar todas las actividades disponibles
    public function listar_actividades() {
        $sql = "SELECT a.idActividad, a.nombre FROM actividades a";
        $resultado = $this->conexion->query($sql);

        if ($resultado->num_rows > 0) {
            $actividades = [];
            while ($fila = $resultado->fetch_assoc()) {
                $actividades[] = $fila;
            }
            return $actividades; // Devuelve el array con todas las actividades
        } else {
            return []; // Devuelve un array vacío si no hay actividades
        }
    }

    // Método para eliminar una actividad por su id
    public function borrar_actividad($idActividad) {
        $sql = "DELETE FROM actividades WHERE idActividad = $idActividad";
        $resultado = $this->conexion->query($sql);

        if ($resultado) {
            return "Actividad eliminada correctamente.";
        } else {
            return "Error al eliminar la actividad.";
        }
    }

    // Método para obtener los datos de una actividad específica por su id
    public function obtener_actividad_por_id($idActividad) {
        $sql = "SELECT * FROM actividades WHERE idActividad = $idActividad";
        $resultado = $this->conexion->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        } else {
            return false; // Retorna false si no encuentra la actividad
        }
    }

    public function consultar_actividad_id($idActividad) {
        $sql = "SELECT idActividad, nombre, max_al_clases FROM actividades WHERE idActividad = $idActividad";
        $resultado = $this->conexion->query($sql);
    
        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        } else {
            return null;
        }
    }
    

    // método para obtener las etapas seleccionadas de una actividad
    public function obtener_etapas_de_actividad($idActividad){
        $sql = "SELECT idEtapa FROM actividades_etapas WHERE idActividad = $idActividad";
        $resultado = $this->conexion->query($sql);
        $etapas = [];
    
        if($resultado && $resultado->num_rows > 0){
            while($row = $resultado->fetch_assoc()){
                $etapas[] = $row['idEtapa'];
            }
        }
        return $etapas;
    }
    

    public function modificar_actividad($idActividad, $nombre, $etapas) {
        $sql = "UPDATE actividades SET nombre = '$nombre' WHERE idActividad = $idActividad";
        $resultado = $this->conexion->query($sql);
    
        if($resultado){
            $this->conexion->query("DELETE FROM actividades_etapas WHERE idActividad = $idActividad");
    
            foreach ($etapas as $idEtapa) {
                $this->conexion->query("INSERT INTO actividades_etapas (idActividad, idEtapa) VALUES ($idActividad, $idEtapa)");
            }
    
            return "Actividad modificada correctamente.";
        } else {
            return "Error al modificar la actividad.";
        }
    }
    

}
?>
