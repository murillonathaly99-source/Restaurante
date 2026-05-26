<?php
require_once("claseConexionRepartidor.php");
$objetoConexion = new claseConexionRepartidor();

if (isset($_POST['guardar'])) {
    $objetoConexion->insertar($_POST['nombre'], $_POST['telefono']);
}

if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
}

$repartidorEditar = null;
if (isset($_GET['editar'])) {
    $repartidor = $objetoConexion->seleccionarRepartidor($_GET['editar']);
    $repartidorEditar = $repartidor->fetch_assoc();
}

if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['nombre'], $_POST['telefono']);
}

$recibeRepartidores = $objetoConexion->obtenerRepartidores();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Repartidores</title>
<link rel="stylesheet" href="diseño.css">
</head>
<body>
    <h2>Formulario de Repartidor</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $repartidorEditar['id_repartidor'] ?? '' ?>">

        <input type="text" name="nombre" placeholder="Nombre" required value="<?php echo $repartidorEditar['nombre'] ?? '' ?>">
        <input type="text" name="telefono" placeholder="Teléfono" value="<?php echo $repartidorEditar['telefono'] ?? '' ?>">

        <?php if ($repartidorEditar) { ?>
            <button type="submit" name="modificar">Modificar</button>
        <?php } else { ?>
            <button type="submit" name="guardar">Guardar</button>
        <?php } ?>
    </form>

    <h2>Lista de Repartidores</h2>
  <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
        <?php while ($repartidor = $recibeRepartidores->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $repartidor['id_repartidor']; ?></td>
                <td><?php echo $repartidor['nombre']; ?></td>
                <td><?php echo $repartidor['telefono']; ?></td>
                <td>
                    <a href="?editar=<?php echo $repartidor['id_repartidor']; ?>">Editar</a>
                    <a href="?eliminar=<?php echo $repartidor['id_repartidor']; ?>" onclick="return confirm('¿Desea eliminar este repartidor?')">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
