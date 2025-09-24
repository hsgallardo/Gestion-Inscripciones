<?php
class Musuarios {
    private $conexion;

    public function __construct() {
        require_once("conexion.php");
        $this->conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);    
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // <-- Añade esta línea    
    }

    // Comprueba si hay usuarios en la tabla usuarios
    public function comprobar_usuarios() {
        $sql = "SELECT * FROM usuarios";  // Consulta para obtener todos los usuarios
        $resultado = $this->conexion->query($sql);

        if ($resultado) {
            // Si hay al menos un usuario, devuelve "Hay usuarios"
            if ($resultado->num_rows > 0) {
                return "Hay usuarios";
            } else {
                // Si no hay usuarios, devuelve "No hay usuarios"
                return "No hay usuarios";
            }
        }
    }

    // Registra un nuevo administrador en la tabla usuarios usando consulta preparada para mayor seguridad
    public function registrar_admin($nombre, $correo, $password) {
        // Preparar la consulta con parámetros
        $sql = "INSERT INTO usuarios (nombre, correo, pw, perfil) VALUES (?, ?, ?, 'A')";
        $stmt = $this->conexion->prepare($sql);

        if ($stmt) {
            // Vincula los parámetros (nombre, correo, password)
            $stmt->bind_param("sss", $nombre, $correo, $password);
            // Ejecuta la consulta
            $resultado = $stmt->execute();

            if ($resultado) {
                return "Admin dado de alta correctamente";
            } else {
                return "Error al dar de alta el admin.";
            }
        } else {
            return "Error al preparar la consulta.";
        }
    }

    // Autentica un usuario comprobando correo y contraseña
    public function autenticar_usuario($correo, $password) {
        // Consulta preparada para buscar el usuario por correo
        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $this->conexion->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("s", $correo);  // Vincula el parámetro correo
            $stmt->execute();                  // Ejecuta la consulta
            $resultado = $stmt->get_result(); // Obtiene el resultado

            // Si encontró exactamente un usuario
            if ($resultado && $resultado->num_rows === 1) {
                $usuario = $resultado->fetch_assoc(); // Obtiene datos del usuario

                // Verifica que la contraseña coincida con el hash almacenado
                if (password_verify($password, $usuario['pw'])) {
                    return $usuario; // Devuelve datos del usuario autenticado
                }
            }
        }

        // Si no encontró usuario o la contraseña es incorrecta devuelve false
        return false;
    }

    public function obtener_ultima_actividad() {
        $sql = "SELECT idActividad, nombre FROM actividades ORDER BY idActividad DESC LIMIT 1";
        $resultado = $this->conexion->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return false;
    }


}
?>
