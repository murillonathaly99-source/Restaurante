<?php
require_once("claseConexionPedido.php");
$objetoConexion = new claseConexionPedido();

/* ELIMINAR PRIMERO */
if (isset($_GET['eliminar'])) {

    $id = $_GET['eliminar'];

    /* borrar detalle primero */
    $conexion = new mysqli("localhost","root","murillo201","pedidos_db");
    $conexion->query("DELETE FROM detalle_pedido WHERE id_pedido='$id'");

    /* borrar pedido */
    $objetoConexion->eliminar($id);

    header("Location: implementaPedido.php");
    exit();
}

/* GUARDAR */
if (isset($_POST['guardar'])) {
    $objetoConexion->insertar(
        $_POST['fecha'],
        $_POST['id_cliente'],
        $_POST['id_restaurante'],
        $_POST['id_repartidor']
    );

    header("Location: implementaPedido.php");
    exit();
}

/* EDITAR */
$pedidoEditar = null;

if (isset($_GET['editar'])) {
    $pedido = $objetoConexion->seleccionarPedido($_GET['editar']);
    $pedidoEditar = $pedido->fetch_assoc();
}

/* MODIFICAR */
if (isset($_POST['modificar'])) {
    $objetoConexion->modificar(
        $_POST['id'],
        $_POST['fecha'],
        $_POST['id_cliente'],
        $_POST['id_restaurante'],
        $_POST['id_repartidor']
    );

    header("Location: implementaPedido.php");
    exit();
}

/* LISTAR */
$recibePedidos = $objetoConexion->obtenerPedidos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>CRUD Pedidos</title>
<link rel="stylesheet" href="diseño.css">
</head>

<body>

<h2>Formulario Pedido</h2>

<form method="POST">

<input type="hidden" name="id"
value="<?php echo $pedidoEditar['id_pedido'] ?? ''; ?>">

<input type="date" name="fecha" required
value="<?php echo $pedidoEditar['fecha'] ?? ''; ?>">

<input type="number" name="id_cliente"
placeholder="ID Cliente" required
value="<?php echo $pedidoEditar['id_cliente'] ?? ''; ?>">

<input type="number" name="id_restaurante"
placeholder="ID Restaurante" required
value="<?php echo $pedidoEditar['id_restaurante'] ?? ''; ?>">

<input type="number" name="id_repartidor"
placeholder="ID Repartidor" required
value="<?php echo $pedidoEditar['id_repartidor'] ?? ''; ?>">

<?php if ($pedidoEditar) { ?>
<button type="submit" name="modificar">Modificar</button>
<?php } else { ?>
<button type="submit" name="guardar">Guardar</button>
<?php } ?>

</form>

<h2>Lista de Pedidos</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Fecha</th>
<th>ID Cliente</th>
<th>ID Restaurante</th>
<th>ID Repartidor</th>
<th>Acciones</th>
</tr>

<?php while ($pedido = $recibePedidos->fetch_assoc()) { ?>

<tr>

<td><?php echo $pedido['id_pedido']; ?></td>
<td><?php echo $pedido['fecha']; ?></td>
<td><?php echo $pedido['id_cliente']; ?></td>
<td><?php echo $pedido['id_restaurante']; ?></td>
<td><?php echo $pedido['id_repartidor']; ?></td>

<td>

<a href="?editar=<?php echo $pedido['id_pedido']; ?>">
Editar
</a>

<a href="?eliminar=<?php echo $pedido['id_pedido']; ?>"
onclick="return confirm('¿Desea eliminar este pedido completo?')">
Eliminar
</a>

<a href="implementaDetallePedido.php?id=<?php echo $pedido['id_pedido']; ?>">
Detalle
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>