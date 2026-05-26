<?php
require_once("claseConexionProducto.php");
$objetoConexion = new claseConexionProducto();

if (isset($_POST['guardar'])) {
    $objetoConexion->insertar($_POST['nombre'], $_POST['precio'], $_POST['id_restaurante']);
}

if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
}

$productoEditar = null;
if (isset($_GET['editar'])) {
    $producto = $objetoConexion->seleccionarProducto($_GET['editar']);
    $productoEditar = $producto->fetch_assoc();
}

if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['nombre'], $_POST['precio'], $_POST['id_restaurante']);
}

$recibeProductos = $objetoConexion->obtenerProductos();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Productos</title>
    <link rel="stylesheet" href="diseño.css">
</head>
<body>
    <h2>Formulario de Producto</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $productoEditar['id_producto'] ?? '' ?>">

        <input type="text" name="nombre" placeholder="Nombre" required value="<?php echo $productoEditar['nombre'] ?? '' ?>">
        <input type="number" step="0.01" name="precio" placeholder="Precio" required value="<?php echo $productoEditar['precio'] ?? '' ?>">
        <input type="number" name="id_restaurante" placeholder="ID Restaurante" required value="<?php echo $productoEditar['id_restaurante'] ?? '' ?>">

        <?php if ($productoEditar) { ?>
            <button type="submit" name="modificar">Modificar</button>
        <?php } else { ?>
            <button type="submit" name="guardar">Guardar</button>
        <?php } ?>
    </form>

    <h2>Lista de Productos</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>ID Restaurante</th>
            <th>Acciones</th>
        </tr>
        <?php while ($producto = $recibeProductos->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $producto['id_producto']; ?></td>
                <td><?php echo $producto['nombre']; ?></td>
                <td><?php echo $producto['precio']; ?></td>
                <td><?php echo $producto['id_restaurante']; ?></td>
                <td>
                    <a href="?editar=<?php echo $producto['id_producto']; ?>">Editar</a>
                    <a href="?eliminar=<?php echo $producto['id_producto']; ?>" onclick="return confirm('¿Desea eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
