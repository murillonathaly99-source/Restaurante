<?php
class claseConexionRestaurante {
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

    public function obtenerRestaurantes() {
        return $this->conexion->query("SELECT * FROM restaurantes");
    }

    public function insertar($nombre, $direccion) {
        $sql = "INSERT INTO restaurantes (nombre, direccion) VALUES ('$nombre','$direccion')";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM restaurantes WHERE id_restaurante=$id");
    }

    public function seleccionarRestaurante($id) {
        return $this->conexion->query("SELECT * FROM restaurantes WHERE id_restaurante=$id");
    }

    public function modificar($id, $nombre, $direccion) {
        $sql = "UPDATE restaurantes SET nombre='$nombre', direccion='$direccion' WHERE id_restaurante=$id";
        return $this->conexion->query($sql);
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>
