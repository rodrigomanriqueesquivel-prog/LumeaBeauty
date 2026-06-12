<?php
// Asegúrate de que este archivo esté guardado exactamente como: controllers/ReservaController.php

class ReservaController {
    private $db;

    // El constructor recibe la conexión '$conn' enviada desde el index.php
    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // Función principal que procesa el formulario cuando se presiona el botón
    public function procesarReserva() {
        if (isset($_POST['guardar_reserva'])) {
            
            // Recolectamos y limpiamos los datos enviados por el método POST
            $nombre_cliente = mysqli_real_escape_string($this->db, $_POST['nombre_cliente']);
            $correo_cliente = mysqli_real_escape_string($this->db, $_POST['correo_cliente']);
            $id_servicio    = intval($_POST['id_servicio']);
            $fecha          = mysqli_real_escape_string($this->db, $_POST['fecha']);

            // Query de inserción (Asegúrate de que los nombres de tus columnas coincidan con tu DB)
            $query = "INSERT INTO reservas (nombre_cliente, correo_cliente, id_servicio, fecha) 
                      VALUES ('$nombre_cliente', '$correo_cliente', '$id_servicio', '$fecha')";

            if (mysqli_query($this->db, $query)) {
                // Alerta bonita de éxito y redirección automática para refrescar la vista
                echo "<script>
                        alert('¡Tu cita en LUMÉA ha sido agendada con éxito! ✨🌿');
                        window.location.href = 'index.php';
                      </script>";
                exit();
            } else {
                // En caso de que falle la base de datos, te mostrará el error exacto de SQL
                echo "<script>
                        alert('Error al guardar la reserva: " . mysqli_error($this->db) . "');
                      </script>";
            }
        }
    }
}
?>