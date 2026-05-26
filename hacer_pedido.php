<?php
include("menu.php");
session_start();

$mysqli = new mysqli("localhost", "root", "murillo201", "pedidos_db");

$idRest = $_GET['id'] ?? 0;
$sql = "SELECT * FROM productos WHERE id_restaurante=$idRest";
$productos = $mysqli->query($sql);

// Confirmar pedido
if (isset($_POST['confirmar_pedido_final'])) {
    $detalles = json_decode($_POST['json_detalles'], true);
    $totalFinal = floatval($_POST['total_final']);
    $idCliente = $_SESSION['id_cliente'] ?? 0;

    if (!empty($detalles) && $totalFinal > 0 && $idCliente > 0) {

        // Seleccionar repartidor aleatorio
        $sqlRepartidor = "SELECT id_repartidor FROM repartidores ORDER BY RAND() LIMIT 1";
        $resRepartidor = $mysqli->query($sqlRepartidor);
        $repartidor = $resRepartidor->fetch_assoc();
        $idRepartidor = $repartidor['id_repartidor'];

        // Insertar pedido
        $mysqli->query("INSERT INTO pedidos (fecha, id_cliente, id_restaurante, id_repartidor) 
                        VALUES (NOW(), $idCliente, $idRest, $idRepartidor)");
        $idPedido = $mysqli->insert_id;

        // Insertar detalles
        foreach ($detalles as $item) {
            $idP = intval($item['id']);
            $cant = intval($item['cantidad']);

            if ($cant > 0) {
                $mysqli->query("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad) 
                                VALUES ($idPedido, $idP, $cant)");
            }
        }

        // Insertar venta
        $mysqli->query("INSERT INTO venta (fecha, total, estado, id_pedido) 
                        VALUES (NOW(), $totalFinal, 'Pendiente', $idPedido)");

        header("Location: recibo.php?id=$idPedido");
        exit();
    } else {
        echo "<script>alert('Error al confirmar pedido');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú</title>
<link rel="stylesheet" href="diseño.css">
</head>
<body>

<div class="content">
<h2>Menú del Restaurante</h2>

<div class="grid">

<?php while($p = $productos->fetch_assoc()): ?>
<div class="card">

    <div class="logo <?php echo strtolower(str_replace(' ','',$p['nombre'])); ?>"></div>

    <h3><?php echo $p['nombre']; ?></h3>
    <p>$<?php echo number_format($p['precio'],2); ?></p>

    <input type="number"
           id="cant_<?php echo $p['id_producto']; ?>"
           value="1"
           min="1">

    <button type="button"
        onclick="agregar(
        <?php echo $p['id_producto']; ?>,
        '<?php echo $p['nombre']; ?>',
        <?php echo $p['precio']; ?>
        )">
        Añadir
    </button>

</div>
<?php endwhile; ?>

</div>


<div class="carrito">
    <h3>Carrito</h3>
    <ul id="lista"></ul>
    <p>Total: $<span id="totalTxt">0.00</span></p>

    <form method="POST">
        <input type="hidden" name="json_detalles" id="json_detalles">
        <input type="hidden" name="total_final" id="total_final_input">

        <button type="submit" name="confirmar_pedido_final">
            Confirmar Pedido
        </button>
    </form>
</div>

</div>


<script>
let carrito = [];

function agregar(id,nombre,precio){

    const cant = parseInt(
        document.getElementById('cant_'+id).value
    );

    if(isNaN(cant) || cant <= 0){
        alert("Cantidad inválida");
        return;
    }

    let existe = carrito.find(x => x.id === id);

    if(existe){
        existe.cantidad += cant;
        existe.subtotal = existe.cantidad * existe.precio;
    }else{
        carrito.push({
            id:id,
            nombre:nombre,
            precio:precio,
            cantidad:cant,
            subtotal:precio*cant
        });
    }

    actualizar();
}

function actualizar(){

    const lista = document.getElementById("lista");
    const totalTxt = document.getElementById("totalTxt");
    const json = document.getElementById("json_detalles");
    const totalInput = document.getElementById("total_final_input");

    lista.innerHTML = "";

    let total = 0;

    carrito.forEach((item,i)=>{

        total += item.subtotal;

        lista.innerHTML += `
        <li>
        ${item.nombre} - ${item.cantidad} x $${item.precio}
        = $${item.subtotal.toFixed(2)}
        <button type="button" onclick="quitar(${i})">X</button>
        </li>`;
    });

    totalTxt.innerText = total.toFixed(2);
    json.value = JSON.stringify(carrito);
    totalInput.value = total.toFixed(2);
}

function quitar(i){
    carrito.splice(i,1);
    actualizar();
}
</script>

</body>
</html>