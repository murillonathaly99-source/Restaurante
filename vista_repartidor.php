<?php
session_start();
if($_SESSION['rol'] != 2){
    header("Location: login_repartidor.php");
    exit();
}

$mysqli = new mysqli("localhost","root","murillo201","pedidos_db");
$idRepartidor = $_SESSION['id_repartidor'];

// Marcar pedido como entregado
if(isset($_POST['entregar'])){
    $idPedido = intval($_POST['id_pedido']);
    $mysqli->query("UPDATE venta SET estado='Entregado' WHERE id_pedido=$idPedido");
}

// Pedido activo
$sqlActivo = "SELECT p.id_pedido, p.fecha, c.nombre AS cliente, r.nombre AS restaurante, v.total, v.estado
              FROM pedidos p
              JOIN clientes c ON p.id_cliente=c.id_cliente
              JOIN restaurantes r ON p.id_restaurante=r.id_restaurante
              JOIN venta v ON p.id_pedido=v.id_pedido
              WHERE p.id_repartidor=$idRepartidor AND v.estado='Pendiente'
              LIMIT 1";
$activo = $mysqli->query($sqlActivo);

// Historial
$sqlHistorial = "SELECT p.id_pedido, p.fecha, r.nombre AS restaurante, v.total, v.estado
                 FROM pedidos p
                 JOIN restaurantes r ON p.id_restaurante=r.id_restaurante
                 JOIN venta v ON p.id_pedido=v.id_pedido
                 WHERE p.id_repartidor=$idRepartidor AND v.estado='Entregado'
                 ORDER BY p.id_pedido DESC";
$historial = $mysqli->query($sqlHistorial);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Repartidor</title>
<link rel="stylesheet" href="diseño.css">
</head>
<body>
<h2>Pedido Activo</h2>
<?php if($activo && $activo->num_rows>0): 
    $p = $activo->fetch_assoc(); ?>
    <p><b>ID Pedido:</b> #<?php echo $p['id_pedido']; ?></p>
    <p><b>Cliente:</b> <?php echo $p['cliente']; ?></p>
    <p><b>Restaurante:</b> <?php echo $p['restaurante']; ?></p>
    <p><b>Total:</b> $<?php echo number_format($p['total'],2); ?></p>
    <form method="POST">
        <input type="hidden" name="id_pedido" value="<?php echo $p['id_pedido']; ?>">
        <button type="submit" name="entregar">Marcar como Entregado</button>
    </form>
<?php else: ?>
    <p>No tienes pedidos activos.</p>
<?php endif; ?>

<h2>Historial de Pedidos Entregados</h2>
<table border="1" style="width:100%;">
<tr><th>ID</th><th>Fecha</th><th>Restaurante</th><th>Total</th><th>Estado</th></tr>
<?php while($h = $historial->fetch_assoc()): ?>
<tr>
    <td>#<?php echo $h['id_pedido']; ?></td>
    <td><?php echo $h['fecha']; ?></td>
    <td><?php echo $h['restaurante']; ?></td>
    <td>$<?php echo number_format($h['total'],2); ?></td>
    <td><?php echo $h['estado']; ?></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>