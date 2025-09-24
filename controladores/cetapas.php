<?php
class Cetapas {
    private $objetapas;

    public function __construct() {
        require_once("modelos/metapas.php");
        $this->objetapas = new Metapas();
    }

    // Método para obtener todas las etapas desde la base de datos
    public function listar_etapas() {
        // Llama al método del modelo para listar etapas y devuelve el resultado
        return $this->objetapas->listar_etapas();
    }

    // Método para agregar una nueva etapa 
    public function alta_etapa() {
        // Obtiene el nombre de la etapa enviado por formulario (POST)
        $nombreEtapa = $_POST['nombreEtapa'];

        // Valida que el nombre no esté vacío
        if(empty($nombreEtapa)){
            return "La etapa no puede estar vacía";
        }

        // Llama al método del modelo para insertar la etapa y retorna el resultado
        return $this->objetapas->alta_etapa($nombreEtapa);
    }
}
?>
