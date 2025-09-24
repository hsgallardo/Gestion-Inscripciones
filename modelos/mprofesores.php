<?php
class Mprofesores {
    private $conexion;

    public function __construct() {
        require_once("conexion.php");
        $this->conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // <-- Añade esta línea
    }

    // Registrar un profesor en la tabla usuarios con perfil 'P' (profesor)
    public function registrar_profesor($nombre, $correo, $password) {
        try {
            $sql = "INSERT INTO usuarios (nombre, correo, pw, perfil) VALUES ('$nombre', '$correo', '$password', 'P')";
            $resultado = $this->conexion->query($sql);

            if ($resultado) {
                return "Profesor registrado correctamente.";
            } else {
                return "Error al registrar profesor.";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) { // Código de error para clave duplicada
                return "El correo ya están en uso.";
            } else {
                return "Error al registrar profesor.";
            }
        }
    }

    // Borrar un usuario (profesor) por su ID
    public function borrar_usuario($id) {
        // Primero eliminar todos los alumnos relacionados con las clases del profesor
        $sql_alumnos = "
            DELETE alumnos FROM alumnos
            INNER JOIN clases ON alumnos.idClase = clases.idClase
            WHERE clases.idTutor = $id
        ";
        $this->conexion->query($sql_alumnos); // Ejecuta la eliminación de alumnos

        // Después elimina el usuario (profesor) de la tabla usuarios
        $sql_usuario = "DELETE FROM usuarios WHERE idUsuario = $id";
        return $this->conexion->query($sql_usuario); // Ejecuta la eliminación y devuelve resultado
    }

    // Obtener la lista de todos los profesores (perfil 'P')
    public function listar_proferores() {
        $sql = "SELECT idUsuario, nombre, correo FROM usuarios WHERE perfil = 'P'";

        $resultado = $this->conexion->query($sql);

        $profesores = [];
        // Si hay resultados, los añade a un array para devolverlos
        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                $profesores[] = $fila;
            }
        }
        return $profesores; // Retorna el array con todos los profesores
    }

    // Obtener los datos de un profesor específico por su ID
    public function obtener_profesor_por_id($id) {
        $sql = "SELECT idUsuario, nombre, correo FROM usuarios WHERE idUsuario = $id";
        $resultado = $this->conexion->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc(); // Devuelve los datos del profesor
        } else {
            return []; // Si no existe, devuelve un array vacío
        }
    }

    // Actualizar datos de un profesor, con posibilidad de cambiar o no la contraseña
    public function actualizar_profesor($id, $nombre, $correo, $password) {
        if ($password) {
            // Si se proporciona una nueva contraseña, actualiza también el campo pw
            $sql = "UPDATE usuarios SET nombre = '$nombre', correo = '$correo', pw = '$password' WHERE idUsuario = $id";
        } else {
            // Si no se cambia la contraseña, actualiza solo nombre y correo
            $sql = "UPDATE usuarios SET nombre = '$nombre', correo = '$correo' WHERE idUsuario = $id";
        }

        // Ejecuta la consulta y retorna true si tuvo éxito, false en caso contrario
        return $this->conexion->query($sql);
    }
}
?>
