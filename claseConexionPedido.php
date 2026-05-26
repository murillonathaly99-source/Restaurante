<?php
class claseConexionPedido {

    private $host = "localhost";
    private $usuario = "root";
    private $password = "murillo201";
    private $bd = "pedidos_db";
    private $puerto = 3306;
    private $conexion;

    public function __construct() {

        $this->conexion = new mysqli(
            $this->host,
            $this->usuario,
            $this->password,
            $this->bd,
            $this->puerto
        );

        if ($this->conexion->connect_error) {
            die("Error de conexión: " . $this->conexion->connect_error);
        }
    }

    public function obtenerPedidos() {
        return $this->conexion->query("SELECT * FROM pedidos");
    }

    public function insertar($fecha, $id_cliente, $id_restaurante, $id_repartidor) {

        $sql = "INSERT INTO pedidos
                (fecha,id_cliente,id_restaurante,id_repartidor)
                VALUES
                ('$fecha','$id_cliente','$id_restaurante','$id_repartidor')";

        return $this->conexion->query($sql);
    }

    public function eliminar($id) {

        /* BORRAR DETALLES PRIMERO */
        $this->conexion->query(
            "DELETE FROM detalle_pedido WHERE id_pedido='$id'"
        );

        /* BORRAR VENTA SI EXISTE */
        $this->conexion->query(
            "DELETE FROM venta WHERE id_pedido='$id'"
        );

        /* BORRAR PEDIDO */
        return $this->conexion->query(
            "DELETE FROM pedidos WHERE id_pedido='$id'"
        );
    }

    public function seleccionarPedido($id) {
        return $this->conexion->query(
            "SELECT * FROM pedidos WHERE id_pedido='$id'"
        );
    }

    public function modificar($id, $fecha, $id_cliente, $id_restaurante, $id_repartidor) {

        $sql = "UPDATE pedidos SET
                fecha='$fecha',
                id_cliente='$id_cliente',
                id_restaurante='$id_restaurante',
                id_repartidor='$id_repartidor'
                WHERE id_pedido='$id'";

        return $this->conexion->query($sql);
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>