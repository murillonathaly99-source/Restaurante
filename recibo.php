<?php
include("menu.php");
session_start();

$mysqli = new mysqli("localhost", "root", "murillo201", "pedidos_db");

$idPedido = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($idPedido <= 0) {
    die("<p style='color:red;'>No se recibió un ID de pedido válido.</p>");
}

// Datos del pedido
$sqlPedido = "SELECT p.id_pedido, p.fecha, c.nombre AS cliente, r.nombre AS restaurante, rep.nombre AS repartidor
              FROM pedidos p
              JOIN clientes c ON p.id_cliente = c.id_cliente
              JOIN restaurantes r ON p.id_restaurante = r.id_restaurante
              JOIN repartidores rep ON p.id_repartidor = rep.id_repartidor
              WHERE p.id_pedido = $idPedido";
$resPedido = $mysqli->query($sqlPedido);

if (!$resPedido || $resPedido->num_rows == 0) {
    die("<p style='color:red;'>No se encontró el pedido.</p>");
}
$pedido = $resPedido->fetch_assoc();

$sqlDetalle = "SELECT pr.nombre, d.cantidad, pr.precio, (d.cantidad * pr.precio) AS subtotal
               FROM detalle_pedido d
               JOIN productos pr ON d.id_producto = pr.id_producto
               WHERE d.id_pedido = $idPedido";
$detalles = $mysqli->query($sqlDetalle);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo Pedido #<?php echo $idPedido; ?></title>
</head>
<body>
<div class="content">
    <h2>Recibo del Pedido #<?php echo $idPedido; ?></h2>
    <p><b>Cliente:</b> <?php echo $pedido['cliente']; ?></p>
    <p><b>Restaurante:</b> <?php echo $pedido['restaurante']; ?></p>
    <p><b>Repartidor:</b> <?php echo $pedido['repartidor']; ?></p>
    <p><b>Fecha:</b> <?php echo $pedido['fecha']; ?></p>

    <table border="1" style="width:100%; margin-top:20px;">
        <tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr>
        <?php 
        $total = 0;
        while($d = $detalles->fetch_assoc()):
            $total += $d['subtotal'];
        ?>
        <tr>
            <td><?php echo $d['nombre']; ?></td>
            <td><?php echo $d['cantidad']; ?></td>
            <td>$<?php echo number_format($d['precio'],2); ?></td>
            <td>$<?php echo number_format($d['subtotal'],2); ?></td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="3" style="text-align:right;"><b>Total:</b></td>
            <td><b>$<?php echo number_format($total,2); ?></b></td>
        </tr>
    </table>
</div>
</body>
</html>
