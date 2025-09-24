<?php
class Cusuarios{
    private $objusuarios;

    public function __construct(){
        require_once("modelos/musuarios.php");
        $this->objusuarios = new Musuarios();
    }

    // Método para comprobar si hay usuarios en la base de datos
    public function comprobar_usuarios(){
        $resultado = $this->objusuarios->comprobar_usuarios();
        return $resultado;
    }

    //// Método para registrar un administrador nuevo
    //// Método para registrar un administrador nuevo
    public function registrar_admin(){
        //Verifica que se hayan enviado los datos necesarios del formulario
        if (!empty($_POST['nombre']) && !empty($_POST['correo']) && !empty($_POST['password']) && !empty($_POST['password2'])) {
            //Recoje los datos del formulario
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $password = $_POST['password'];
            $password2 = $_POST['password2'];

            // Validar que ambas contraseñas coincidan
            if ($password !== $password2) {
                return "Las contraseñas no coinciden.";
            }

            // Encripta la contraseña para que no se guarde en texto plano en la base de datos
            $passwordEncriptada = password_hash($password, PASSWORD_DEFAULT);
            // Llama al método del modelo para guardar el usuario con la contraseña encriptada
            return $this->objusuarios->registrar_admin($nombre, $correo, $passwordEncriptada);
        } else {
            return "Faltan datos para registrar al administrador.";
        }
    }

 
    // Método para autenticar a un usuario con los datos recibidos por POST, para el inicio de sesion

    public function autenticar_usuario() {
        if (!empty($_POST['correo']) && !empty($_POST['password'])) {
            $correo = $_POST['correo'];
            $password = $_POST['password'];
            $usuario = $this->objusuarios->autenticar_usuario($correo, $password);

            if ($usuario) {
                session_start();
                $_SESSION['idUsuario'] = $usuario['idUsuario'];
                $_SESSION['correo'] = $usuario['correo'];
                $_SESSION['perfil'] = $usuario['perfil'];

                // Obtener la última actividad añadida
                $ultimaActividad = $this->objusuarios->obtener_ultima_actividad();

                if ($ultimaActividad) {
                    // Guarda LA cookie (duración 1 día)
                    setcookie('ultima_actividad_id', $ultimaActividad['idActividad'], time() + 86400, "/");
                    setcookie('ultima_actividad_nombre', $ultimaActividad['nombre'], time() + 86400, "/");
                }

                if ($usuario['perfil'] == 'A') {
                    return "A"; 
                } elseif ($usuario['perfil'] == 'P') {
                    return "P"; 
                } else {
                    return "Perfil no reconocido.";
                }
            } else {
                return "Correo o contraseña incorrectos.";
            }
        } else {
            return "Faltan datos para iniciar sesión.";
        }
    }

}
?>