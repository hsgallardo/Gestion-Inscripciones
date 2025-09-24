<?php
    class Cactividad{
        private $objactividad;

        public function __construct(){
            require_once("modelos/mactividad.php"); 
            $this->objactividad = new Mactividad(); 
        }

         public function alta_actividad() {
            // Verifica que el campo 'nombreActividad' no esté vacío en el formulario enviado por POST
            if (!empty($_POST['nombreActividad'])) {
                $nombreActividad = $_POST['nombreActividad']; // Obtiene el nombre de la actividad

                // Verifica que 'etapa' esté definida y no esté vacía (al menos una etapa seleccionada)
                if (isset($_POST['etapa']) && !empty($_POST['etapa'])) {
                    $etapas = $_POST['etapa']; // Obtiene el array de etapas seleccionadas

                    // Verifica que 'maximo' esté definido y tenga algún valor (no vacío)
                    if (isset($_POST['maximo']) && ($_POST['maximo'])) {
                        $maximo = $_POST['maximo']; // Obtiene el máximo de participantes

                        // Llama al método del modelo para dar de alta la actividad 
                        return $this->objactividad->alta_actividad($nombreActividad, $etapas, $maximo);
                    } else {
                        // Devuelve mensaje de error si el máximo de participantes no es válido
                        return "Debe especificar un número máximo válido de participantes.";
                    }
                    
                } else {
                    // Devuelve mensaje de error si no se seleccionó ninguna etapa
                    return "Debe seleccionar al menos una etapa.";
                }
            } else {
                // Devuelve mensaje de error si el nombre de la actividad está vacío
                return "El nombre de la actividad no puede estar vacío";
            }
        }

        // Método que obtiene la lista de todas las actividades
        public function listar_actividades() {
            // Llama al método listar_actividades del modelo para obtener el listado completo
            $actividades = $this->objactividad->listar_actividades();
            // Devuelve el array con las actividades
            return $actividades;
        }

        // Método para eliminar una actividad usando su ID recibido por GET
        public function borrar_actividad() {
            // Obtiene el ID de la actividad desde el parámetro 'id' de la URL (GET)
            $idActividad = $_GET['id'];
            // Llama al método borrar_actividad del modelo pasándole el ID para eliminar la actividad
            return $this->objactividad->borrar_actividad($idActividad);
        }

        // Método para obtener los datos de una actividad específica por su ID recibido por GET
        public function obtener_actividad_por_id() {
            // Obtiene el ID de la actividad desde el parámetro 'id' de la URL (GET)
            $idActividad = $_GET['id'];
            // Llama al método obtener_actividad_por_id del modelo para recuperar los datos de la actividad
            return $this->objactividad->obtener_actividad_por_id($idActividad);
        }

        public function consultar_actividad_id() {
            $idActividad = $_GET['idactividad'];
            return $this->objactividad->consultar_actividad_id($idActividad);
        }

        public function obtener_etapas_de_actividad() {
            $idactividad = $_GET['idactividad'];

            return $this->objactividad->obtener_etapas_de_actividad($idactividad);
        }

        public function modificar_actividad() {
            $idactividad = $_POST['idactividad'];//// Obtiene el ID de la actividad desde el formulario
            $nombreActividad = $_POST['nombreActividad'];// // Obtiene el nombre de la actividad desde el formulario
            
            if (isset($_POST['etapa'])) {// // Obtiene las etapas seleccionadas, o array vacío
                $etapas = $_POST['etapa'];
            } else {
                $etapas = array();
            }

            return $this->objactividad->modificar_actividad($idactividad, $nombreActividad, $etapas);
        }

        
        
    }
?>

