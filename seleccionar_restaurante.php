<?php
$mysqli = new mysqli("localhost", "root", "murillo201", "pedidos_db");
$res = $mysqli->query("SELECT * FROM restaurantes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Seleccionar Restaurante</title>
    <link rel="stylesheet" href="diseño.css">
</head>
<body>
    <h2>Selecciona tu Restaurante</h2>

    <div class="grid">
        <?php while($r = $res->fetch_assoc()): ?>
            <div class="card">
                <div class="logo <?php echo strtolower(str_replace(' ', '', $r['nombre'])); ?>"></div>
                <h3><?php echo $r['nombre']; ?></h3>
                <p><?php echo $r['direccion']; ?></p>
                <a href="hacer_pedido.php?id=<?php echo $r['id_restaurante']; ?>" class="btn">
                    🍽️ Ver Menú
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
