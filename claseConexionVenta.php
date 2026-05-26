<?php
class claseConexionVenta {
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

    public function obtenerVentas() {
        return $this->conexion->query("SELECT * FROM venta");
    }

    public function insertar($fecha, $total, $estado, $id_pedido) {
        $sql = "INSERT INTO venta (fecha, total, estado, id_pedido) 
                VALUES ('$fecha','$total','$estado','$id_pedido')";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM venta WHERE id_venta=$id");
    }

    public function seleccionarVenta($id) {
        return $this->conexion->query("SELECT * FROM venta WHERE id_venta=$id");
    }

    public function modificar($id, $fecha, $total, $estado, $id_pedido) {
        $sql = "UPDATE venta 
                SET fecha='$fecha', total='$total', estado='$estado', id_pedido='$id_pedido' 
                WHERE id_venta=$id";
        return $this->conexion->query($sql);
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>