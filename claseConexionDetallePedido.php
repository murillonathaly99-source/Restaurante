<?php
class claseConexionDetallePedido {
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

    public function obtenerDetalles() {
        return $this->conexion->query("SELECT * FROM detalle_pedido");
    }

    public function insertar($id_pedido, $id_producto, $cantidad) {
        $sql = "INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad) 
                VALUES ('$id_pedido','$id_producto','$cantidad')";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM detalle_pedido WHERE id_detalle=$id");
    }

    public function seleccionarDetalle($id) {
        return $this->conexion->query("SELECT * FROM detalle_pedido WHERE id_detalle=$id");
    }

    public function modificar($id, $id_pedido, $id_producto, $cantidad) {
        $sql = "UPDATE detalle_pedido 
                SET id_pedido='$id_pedido', id_producto='$id_producto', cantidad='$cantidad' 
                WHERE id_detalle=$id";
        return $this->conexion->query($sql);
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>
