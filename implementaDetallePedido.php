<?php
require_once("claseConexionDetallePedido.php");
$objetoConexion = new claseConexionDetallePedido();

/* ID DEL PEDIDO */
$idPedido = $_GET['id'] ?? $_POST['id_pedido'] ?? 0;

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
    header("Location: implementaDetallePedido.php?id=" . $idPedido);
    exit();
}

/* GUARDAR */
if (isset($_POST['guardar'])) {
    $objetoConexion->insertar(
        $_POST['id_pedido'],
        $_POST['id_producto'],
        $_POST['cantidad']
    );

    header("Location: implementaDetallePedido.php?id=" . $idPedido);
    exit();
}

/* EDITAR */
$detalleEditar = null;

if (isset($_GET['editar'])) {
    $detalle = $objetoConexion->seleccionarDetalle($_GET['editar']);
    $detalleEditar = $detalle->fetch_assoc();
}

/* MODIFICAR */
if (isset($_POST['modificar'])) {
    $objetoConexion->modificar(
        $_POST['id'],
        $_POST['id_pedido'],
        $_POST['id_producto'],
        $_POST['cantidad']
    );

    header("Location: implementaDetallePedido.php?id=" . $idPedido);
    exit();
}

/* LISTAR */
$recibeDetalles = $objetoConexion->obtenerDetalles();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Detalle Pedido</title>
<link rel="stylesheet" href="diseño.css">
</head>

<body>

<h2>Detalle del Pedido #<?php echo $idPedido; ?></h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $detalleEditar['id_detalle'] ?? ''; ?>">
<input type="hidden" name="id_pedido" value="<?php echo $idPedido; ?>">

<input type="number"
name="id_producto"
placeholder="ID Producto"
required
value="<?php echo $detalleEditar['id_producto'] ?? ''; ?>">

<input type="number"
name="cantidad"
placeholder="Cantidad"
required
value="<?php echo $detalleEditar['cantidad'] ?? ''; ?>">

<?php if ($detalleEditar) { ?>
<button type="submit" name="modificar">Modificar</button>
<?php } else { ?>
<button type="submit" name="guardar">Guardar</button>
<?php } ?>

</form>

<h2>Lista del Pedido #<?php echo $idPedido; ?></h2>

<table border="1">
<tr>
<th>ID</th>
<th>ID Pedido</th>
<th>ID Producto</th>
<th>Cantidad</th>
<th>Acciones</th>
</tr>

<?php while ($detalle = $recibeDetalles->fetch_assoc()) { ?>

<?php if ($detalle['id_pedido'] == $idPedido) { ?>

<tr>
<td><?php echo $detalle['id_detalle']; ?></td>
<td><?php echo $detalle['id_pedido']; ?></td>
<td><?php echo $detalle['id_producto']; ?></td>
<td><?php echo $detalle['cantidad']; ?></td>

<td>

<a href="?id=<?php echo $idPedido; ?>&editar=<?php echo $detalle['id_detalle']; ?>">
Editar
</a>

<a href="?id=<?php echo $idPedido; ?>&eliminar=<?php echo $detalle['id_detalle']; ?>"
onclick="return confirm('¿Desea eliminar este detalle?')">
Eliminar
</a>

</td>
</tr>

<?php } ?>

<?php } ?>

</table>

<br><br>

<a href="implementaPedido.php">← Volver a Pedidos</a>

</body>
</html>