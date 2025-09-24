<?php

class Cprofesores {
    private $objprofesores;

    public function __construct() {
        require_once("modelos/mprofesores.php");
        $this->objprofesores = new Mprofesores();
    }

    // Método para registrar un nuevo profesor
    public function registrar_profesor() {
        // Verifica que los campos obligatorios no estén vacíos
        if (empty($_POST['nombre']) || empty($_POST['correo']) || empty($_POST['password'])) {
            return "Todos los campos son obligatorios.";
        }

        // Obtiene los datos del formulario
        $nombre = ($_POST['nombre']);
        $correo = ($_POST['correo']);
        // Hashea la contraseña para seguridad
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Llama al modelo para insertar el profesor y retorna mensaje según resultado
        return $this->objprofesores->registrar_profesor($nombre, $correo, $password);
    }

    // Método para borrar un profesor usando el ID pasado por GET
    public function borrar_usuario() {
        // Verifica que se haya pasado un id válido
        if (!empty($_GET['id'])) {
            $id = $_GET['id'];
            // Llama al modelo para borrar el profesor y retorna mensaje según resultado
            if ($this->objprofesores->borrar_usuario($id)) {
                return "Usuario borrado correctamente";
            } else {
                return "Error al borrar usuario";
            }
        }
    }

    // Método que devuelve la lista de todos los profesores
    public function listar_profesores() {
        return $this->objprofesores->listar_proferores();
    }

    // Método para obtener un profesor en específico por su ID
    public function obtener_profesor_por_id($id) {
        return $this->objprofesores->obtener_profesor_por_id($id);
    }

    // Método para actualizar datos de un profesor
    public function actualizar_profesor() {
        // Verifica que los campos obligatorios no estén vacíos
        if (empty($_POST['id']) || empty($_POST['nombre']) || empty($_POST['correo'])) {
            return "Nombre y correo son obligatorios.";
        }

        // Obtiene los datos del formulario
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $password = "";

        // Solo actualiza la contraseña si se ha ingresado una nueva
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        // Llama al modelo para actualizar el profesor y retorna mensaje según resultado
        if ($this->objprofesores->actualizar_profesor($id, $nombre, $correo, $password)) {
            return "Profesor actualizado correctamente";
        } else {
            return "Error al actualizar profesor";
        }
    }

}
?>
