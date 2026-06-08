<?php
require_once __DIR__ . "/config/database.php";

class UsuariosDB {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function usuarioExiste($email) {
        $query = "SELECT id FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    
    public function registrarUsuario($nombre, $email, $telefono, $direccion, $rol, $contrasena) {
        try {
            $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);
            $query = "INSERT INTO usuarios (nombre, email, telefono, direccion, rol, password_hash, activo) 
                      VALUES (:nombre, :email, :telefono, :direccion, :rol, :password_hash, 1)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":nombre", $nombre);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":telefono", $telefono);
            $stmt->bindParam(":direccion", $direccion);
            $stmt->bindParam(":rol", $rol);
            $stmt->bindParam(":password_hash", $hashed_password);
    
            //DEPURACIÓN: Verificar si la consulta SQL se ejecuta correctamente
            if (!$stmt->execute()) {
                throw new Exception("Error en la consulta SQL: " . implode(" ", $stmt->errorInfo()));
            }
    
            return true;
    
        } catch (Exception $e) {
            file_put_contents("debug.log", "Error en registrarUsuario: " . $e->getMessage() . "\n", FILE_APPEND);
            return false;
        }
    }
    

    public function iniciarSesion($email, $contrasena) {
        $query = "SELECT id, nombre, email, telefono, direccion, rol, fecha_registro, password_hash, activo FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$usuario) {
            return ["error" => "El usuario no existe"];
        }

        if ($usuario["activo"] != 1) {
            return ["error" => "La cuenta está inactiva"];
        }

        if (!password_verify($contrasena, $usuario["password_hash"])) {
            return ["error" => "Contraseña incorrecta"];
        }

        // Quitamos el hash antes de devolver el array por seguridad
        unset($usuario["password_hash"]);
        
        return $usuario;
    }

    public function guardarSesion($id, $token) {
        $query = "INSERT INTO sesiones (id_usuario, token) VALUES (:id_usuario, :token)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_usuario", $id);
        $stmt->bindParam(":token", $token);
        return $stmt->execute();
    }

    public function cerrarSesion($token) {
        $query = "DELETE FROM sesiones WHERE token = :token";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        return $stmt->execute();
    }
}
?>
