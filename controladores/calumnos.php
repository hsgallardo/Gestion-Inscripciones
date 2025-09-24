<?php

class Calumnos {
    private $objalumnos;

    public function __construct() {
        require_once("modelos/malumnos.php");
        $this->objalumnos = new Malumnos();
    }


    // Inscribe uno o varios alumnos a una actividad
    public function inscribir_alumnos_actividad() {
        if (!empty($_POST['idActividad']) && isset($_POST['idAlumnos']) && isset($_POST['numSelects'])) {
            $idActividad = $_POST['idActividad'];// Obtiene el id de la actividad desde el formulario
            $idAlumnos = $_POST['idAlumnos'];// Obtiene los ids de los alumnos seleccionados desde el formulario
            $numSelects = $_POST['numSelects'];// Número de selects que se espera

            // Verifica que se haya seleccionado un alumno en todos los campos
            if (count($idAlumnos) !== intval($numSelects)) {// Compara el número de selects con la cantidad de alumnos seleccionados y nos dice el valor numero de selects
                return "Debe seleccionar un alumno en todos los campos";
            }

            foreach ($idAlumnos as   $alu) {
                if (empty($alu)) {
                    return "Debe seleccionar un alumno en el campo";
                }
            }

            return $this->objalumnos->inscribir_alumnos_actividad($idActividad, $idAlumnos);

        } else {
            return "Faltan datos para inscribir alumnos.";
        }
    }

    // Lista los alumnos asociados al tutor actualmente logueado
    public function listar_alumnos_del_tutor() {
        // Verifica que haya sesión con idUsuario para el tutor
        if (!isset($_SESSION['idUsuario'])) {
            return false;  // Usuario no autorizado o no logueado
        }
        $idTutor = $_SESSION['idUsuario'];   // Obtiene el id del tutor desde sesión

        // Llama al modelo para obtener los alumnos del tutor y los retorna
        return $this->objalumnos->listar_alumnos_del_tutor($idTutor);
    }

}

?>