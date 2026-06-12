<?php
// Models/Reserva.php
class Reserva {
    private $conexion;

    public function __construct($conn) {
        $this->conexion = $conn;
    }

    // 🌟 REGISTRA O BUSCA AL USUARIO Y LUEGO CREA LA RESERVA
    public function registrarConUsuario($nombre, $correo, $id_servicio, $fecha) {
        // A. Verificar si el correo ya existe en la tabla usuarios
        $sql_buscar = "SELECT id FROM usuarios WHERE correo = ?";
        $stmt_buscar = $this->conexion->prepare($sql_buscar);
        $stmt_buscar->bind_param("s", $correo);
        $stmt_buscar->execute();
        $resultado = $stmt_buscar->get_result();

        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            $id_usuario = $usuario['id'];
        } else {
            // B. Si es un correo nuevo, creamos el usuario en la BD de inmediato
            $password_defecto = password_hash("lumea123", PASSWORD_DEFAULT);
            $rol = "cliente";
            
            $sql_crear = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?, ?, ?, ?)";
            $stmt_crear = $this->conexion->prepare($sql_crear);
            $stmt_crear->bind_param("ssss", $nombre, $correo, $password_defecto, $rol);
            $stmt_crear->execute();
            
            $id_usuario = $this->conexion->insert_id; // Obtenemos el ID del nuevo usuario
        }

        // C. Ahora guardamos la reserva en la tabla de reservas usando ese id_usuario
        $sql_reserva = "INSERT INTO reservas (id_usuario, id_servicio, fecha_cita, estado) VALUES (?, ?, ?, 'pendiente')";
        $stmt_reserva = $this->conexion->prepare($sql_reserva);
        $stmt_reserva->bind_param("iis", $id_usuario, $id_servicio, $fecha);
        
        return $stmt_reserva->execute();
    }

    public function obtenerTodas() {
        $sql = "SELECT r.*, u.nombre as cliente, s.nombre_servicio 
                FROM reservas r
                JOIN usuarios u ON r.id_usuario = u.id
                JOIN servicios s ON r.id_servicio = s.id";
        return $this->conexion->query($sql);
    }
}
?>