<?php
class claseConexionRepartidor {
    private $host = "localhost";
    private $usuario = "root";
    private $password = "murillo201";
    private $bd = "pedidos_db";
    private $puerto = 3306;
    private $conexion;

    public function __construct() {
        $this->conexion = new mysqli($this->host, $this->usuario, $this->password, $this->bd, $this->puerto);
        if ($this->conexion->connect_error) {
            die("Error de conexión: " . $this->conexion->connect_error);
        }
    }

    public function obtenerRepartidores() {
        return $this->conexion->query("SELECT * FROM repartidores");
    }

    public function insertar($nombre, $telefono) {
        $sql = "INSERT INTO repartidores (nombre, telefono) VALUES ('$nombre','$telefono')";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM repartidores WHERE id_repartidor=$id");
    }

    public function seleccionarRepartidor($id) {
        return $this->conexion->query("SELECT * FROM repartidores WHERE id_repartidor=$id");
    }

    public function modificar($id, $nombre, $telefono) {
        $sql = "UPDATE repartidores SET nombre='$nombre', telefono='$telefono' WHERE id_repartidor=$id";
        return $this->conexion->query($sql);
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>
