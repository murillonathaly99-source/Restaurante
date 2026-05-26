<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("claseConexionVenta.php");
$objetoConexion = new claseConexionVenta();

if (isset($_POST['guardar'])) {
    $objetoConexion->insertar($_POST['fecha'], $_POST['total'], $_POST['estado'], $_POST['id_pedido']);
}

if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
}

$ventaEditar = null;
if (isset($_GET['editar'])) {
    $venta = $objetoConexion->seleccionarVenta($_GET['editar']);
    $ventaEditar = $venta->fetch_assoc();
}

if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['fecha'], $_POST['total'], $_POST['estado'], $_POST['id_pedido']);
}

$recibeVentas = $objetoConexion->obtenerVentas();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Ventas</title>
    <link rel="stylesheet" href="diseño.css">
</head>
<body>
    <h2>Formulario de Venta</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $ventaEditar['id_venta'] ?? '' ?>">

        <input type="date" name="fecha" required value="<?php echo $ventaEditar['fecha'] ?? '' ?>">
        <input type="number" step="0.01" name="total" placeholder="Total" required value="<?php echo $ventaEditar['total'] ?? '' ?>">
        <input type="text" name="estado" placeholder="Estado" required value="<?php echo $ventaEditar['estado'] ?? '' ?>">
        <input type="number" name="id_pedido" placeholder="ID Pedido" required value="<?php echo $ventaEditar['id_pedido'] ?? '' ?>">

        <?php if ($ventaEditar) { ?>
            <button type="submit" name="modificar">Modificar</button>
        <?php } else { ?>
            <button type="submit" name="guardar">Guardar</button>
        <?php } ?>
    </form>

    <h2>Lista de Ventas</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID Venta</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
            <th>ID Pedido</th>
            <th>Acciones</th>
        </tr>
        <?php while ($venta = $recibeVentas->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $venta['id_venta']; ?></td>
                <td><?php echo $venta['fecha']; ?></td>
                <td><?php echo $venta['total']; ?></td>
                <td><?php echo $venta['estado']; ?></td>
                <td><?php echo $venta['id_pedido']; ?></td>
                <td>
                    <a href="?editar=<?php echo $venta['id_venta']; ?>">Editar</a>
                    <a href="?eliminar=<?php echo $venta['id_venta']; ?>" onclick="return confirm('¿Desea eliminar esta venta?')">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>