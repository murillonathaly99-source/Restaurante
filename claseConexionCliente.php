<?php
class claseConexionCliente {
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

    public function obtenerClientes() {
        return $this->conexion->query("SELECT * FROM clientes");
    }

    public function insertar($nombre, $telefono, $direccion) {
        $sql = "INSERT INTO clientes (nombre, telefono, direccion) VALUES ('$nombre','$telefono','$direccion')";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM clientes WHERE id_cliente=$id");
    }

    public function seleccionarCliente($id) {
        return $this->conexion->query("SELECT * FROM clientes WHERE id_cliente=$id");
    }

    public function modificar($id, $nombre, $telefono, $direccion) {
        $sql = "UPDATE clientes SET nombre='$nombre', telefono='$telefono', direccion='$direccion' WHERE id_cliente=$id";
        return $this->conexion->query($sql);
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>
