<?php
class claseConexionProducto {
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

    public function obtenerProductos() {
        return $this->conexion->query("SELECT * FROM productos");
    }

    public function insertar($nombre, $precio, $id_restaurante) {
        $sql = "INSERT INTO productos (nombre, precio, id_restaurante) VALUES ('$nombre','$precio','$id_restaurante')";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM productos WHERE id_producto=$id");
    }

    public function seleccionarProducto($id) {
        return $this->conexion->query("SELECT * FROM productos WHERE id_producto=$id");
    }

    public function modificar($id, $nombre, $precio, $id_restaurante) {
        $sql = "UPDATE productos SET nombre='$nombre', precio='$precio', id_restaurante='$id_restaurante' WHERE id_producto=$id";
        return $this->conexion->query($sql);
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>
