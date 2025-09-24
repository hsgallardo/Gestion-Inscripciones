<?php
class Metapas {

    private $conexion; // Propiedad para almacenar la conexión a la base de datos

    public function __construct(){
        require_once 'conexion.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD); 
    }

    // Método para obtener la lista de etapas 
    public function listar_etapas(){
        // Consulta SQL para seleccionar el id y nombre de todas las etapas
        $sql = "SELECT idEtapa, nombre FROM etapas";
        $resultado = $this->conexion->query($sql); 

        $arrayEtapas = []; // Array para almacenar las etapas obtenidas

        // Verifica que la consulta fue exitosa y que haya resultados
        if ($resultado && $resultado->num_rows > 0) {
            // Recorre cada fila del resultado y la agrega al array
            while ($row = $resultado->fetch_assoc()) {
                $arrayEtapas[] = $row;
            }
        }

        // Devuelve el array con todas las etapas
        return $arrayEtapas; 
    }

    // Método para insertar una nueva etapa en la base de datos
    public function alta_etapa($nombreEtapa){
        try{
            $sql = "INSERT INTO etapas (nombre) VALUES ('$nombreEtapa')";

            $resultado = $this->conexion->query($sql);

            // Si la consulta fue exitosa, retorna mensaje de éxito
            if($resultado){
                return "Etapa registrada correctamente.";
            } else {
                // Si hubo un error en la inserción, retorna mensaje de error
                return "Error al registrar etapa: " ;
            } 
        }catch(mysqli_sql_exception $e){
            // Captura excepciones SQL, por ejemplo, si la etapa ya existe (clave duplicada)
            if ($e->getCode() == 1062){ // Código de error 1062 = entrada duplicada
                return "La etapa ya existe"; 
            }else{

                return "Error al registrar la etapa";
            }
        } 
    }
}
?>
