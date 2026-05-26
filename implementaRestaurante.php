<?php
require_once("claseConexionRestaurante.php");
$objetoConexion = new claseConexionRestaurante();

if (isset($_POST['guardar'])) {
    $objetoConexion->insertar($_POST['nombre'], $_POST['direccion']);
}

if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
}

$restauranteEditar = null;
if (isset($_GET['editar'])) {
    $restaurante = $objetoConexion->seleccionarRestaurante($_GET['editar']);
    $restauranteEditar = $restaurante->fetch_assoc();
}

if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['nombre'], $_POST['direccion']);
}

$recibeRestaurantes = $objetoConexion->obtenerRestaurantes();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Restaurantes</title>
   <link rel="stylesheet" href="diseño.css">
</head>
<body>
    <h2>Formulario de Restaurante</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $restauranteEditar['id_restaurante'] ?? '' ?>">

        <input type="text" name="nombre" placeholder="Nombre" required value="<?php echo $restauranteEditar['nombre'] ?? '' ?>">
        <input type="text" name="direccion" placeholder="Dirección" required value="<?php echo $restauranteEditar['direccion'] ?? '' ?>">

        <?php if ($restauranteEditar) { ?>
            <button type="submit" name="modificar">Modificar</button>
        <?php } else { ?>
            <button type="submit" name="guardar">Guardar</button>
        <?php } ?>
    </form>

    <h2>Lista de Restaurantes</h2>
   <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
        <?php while ($restaurante = $recibeRestaurantes->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $restaurante['id_restaurante']; ?></td>
                <td><?php echo $restaurante['nombre']; ?></td>
                <td><?php echo $restaurante['direccion']; ?></td>
                <td>
                    <a href="?editar=<?php echo $restaurante['id_restaurante']; ?>">Editar</a>
                    <a href="?eliminar=<?php echo $restaurante['id_restaurante']; ?>" onclick="return confirm('¿Desea eliminar este restaurante?')">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
