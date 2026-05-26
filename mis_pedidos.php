<?php
include("menu.php");

$mysqli = new mysqli("localhost", "root", "murillo201", "pedidos_db");
$idCliente = $_SESSION['id_cliente'];

$sql = "SELECT p.id_pedido, p.fecha, r.nombre AS restaurante, rep.nombre AS repartidor, v.total, v.estado
        FROM pedidos p
        JOIN restaurantes r ON p.id_restaurante = r.id_restaurante
        JOIN repartidores rep ON p.id_repartidor = rep.id_repartidor
        JOIN venta v ON p.id_pedido = v.id_pedido
        WHERE p.id_cliente = $idCliente
        ORDER BY p.id_pedido DESC";

$pedidos = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Pedidos</title>
    <link rel="stylesheet" href="diseño.css">
    <style>
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:left; }
        th { background:#333; color:white; }
    </style>
</head>
<body>
<div class="content">
    <h2>Historial de Mis Pedidos</h2>
    <table>
        <tr>
            <th>ID Pedido</th>
            <th>Fecha</th>
            <th>Restaurante</th>
            <th>Repartidor</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Detalle</th>
        </tr>
        <?php if($pedidos && $pedidos->num_rows > 0): ?>
            <?php while($p = $pedidos->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $p['id_pedido']; ?></td>
                    <td><?php echo $p['fecha']; ?></td>
                    <td><?php echo $p['restaurante']; ?></td>
                    <td><?php echo $p['repartidor']; ?></td>
                    <td>$<?php echo number_format($p['total'],2); ?></td>
                    <td><?php echo $p['estado']; ?></td>
                    <td><a href="recibo.php?id=<?php echo $p['id_pedido']; ?>">Ver Recibo</a></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">Aún no has realizado pedidos.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
