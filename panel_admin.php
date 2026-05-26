<?php

session_start();

$host = "localhost";
$user = "root";
$pass = "murillo201";
$db   = "pedidos_db";

// RESPALDO MANUAL
if (isset($_POST['backup'])) {

    $ruta = "respaldos/";

    if (!file_exists($ruta)) {
        mkdir($ruta, 0777, true);
    }

    $fecha = date("Y-m-d_H-i-s");
    $archivo = $ruta . "backup_" . $fecha . ".sql";

    $comando = "C:\\xampp\\mysql\\bin\\mysqldump --user=$user --password=$pass $db > $archivo";
    system($comando);

    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="'.basename($archivo).'"');
    readfile($archivo);
    exit;
}

// GUARDAR CONFIG
if (isset($_POST['guardar_config'])) {

    $frecuencia = $_POST['frecuencia'];

    file_put_contents("config_backup.txt", $frecuencia);

    echo "<script>alert('Configuración guardada');</script>";
}

// RESPALDO AUTOMÁTICO
if (file_exists("config_backup.txt")) {

    $frecuencia = file_get_contents("config_backup.txt");

    $ultimoArchivo = "ultimo_backup.txt";

    $ultimo = file_exists($ultimoArchivo) ? file_get_contents($ultimoArchivo) : 0;

    $ahora = time();

    $ejecutar = false;

    if ($frecuencia == "diario" && ($ahora - $ultimo) > 86400) {
        $ejecutar = true;
    }

    if ($frecuencia == "semanal" && ($ahora - $ultimo) > 604800) {
        $ejecutar = true;
    }

    if ($ejecutar) {

        $ruta = "respaldos/";

        if (!file_exists($ruta)) {
            mkdir($ruta, 0777, true);
        }

        $fecha = date("Y-m-d_H-i-s");

        $archivo = $ruta . "auto_backup_" . $fecha . ".sql";

        $comando = "C:\\xampp\\mysql\\bin\\mysqldump --user=$user --password=$pass $db > $archivo";

        system($comando);

        file_put_contents($ultimoArchivo, $ahora);
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Panel Administrador - Don Porky</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root{
    --primary:#7c3aed;
    --secondary:#ec4899;
    --dark:#111827;
    --text:#6b7280;
    --white:#ffffff;
    --line:#e5e7eb;
    --shadow:0 10px 28px rgba(0,0,0,.08);
    --hover:0 18px 38px rgba(0,0,0,.12);
    --radius:18px;
    --transition:.3s ease;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{

    background:
    radial-gradient(circle at top right, rgba(124,58,237,.08), transparent 25%),
    radial-gradient(circle at bottom left, rgba(236,72,153,.08), transparent 25%),
    linear-gradient(135deg,#f8fafc,#eef2ff,#ffffff);

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:20px;
}

.container{

    width:100%;
    max-width:500px;

    background:var(--white);

    padding:35px;

    border-radius:var(--radius);

    box-shadow:var(--shadow);

    text-align:center;

    transition:var(--transition);
}

.container:hover{

    transform:translateY(-4px);

    box-shadow:var(--hover);
}

h2{

    margin-bottom:25px;

    font-size:34px;

    font-weight:800;

    background:linear-gradient(135deg,var(--primary),var(--secondary));

    -webkit-background-clip:text;

    color:transparent;
}

.manual{

    display:inline-block;

    margin-bottom:20px;

    color:var(--secondary);

    font-weight:700;

    text-decoration:none;
}

.manual:hover{
    text-decoration:underline;
}

ul{
    list-style:none;
}

li{
    margin:12px 0;
}

.menu-btn{

    display:block;

    padding:14px;

    background:linear-gradient(135deg,var(--primary),var(--secondary));

    color:var(--white);

    text-decoration:none;

    border-radius:14px;

    font-weight:700;

    transition:var(--transition);

    box-shadow:0 8px 18px rgba(124,58,237,.18);
}

.menu-btn:hover{

    transform:translateY(-3px);

    box-shadow:0 14px 24px rgba(236,72,153,.22);
}

.btn{

    width:100%;

    padding:14px;

    border:none;

    border-radius:14px;

    background:linear-gradient(135deg,#10b981,#059669);

    color:white;

    font-weight:700;

    cursor:pointer;

    transition:.3s;
}

.btn:hover{

    transform:translateY(-2px);

    box-shadow:0 10px 20px rgba(0,0,0,.15);
}

.select{

    width:100%;

    padding:12px;

    border-radius:12px;

    border:1px solid #ddd;
}

@media(max-width:768px){

    .container{
        padding:25px;
    }

    h2{
        font-size:28px;
    }

    .menu-btn{
        padding:12px;
        font-size:14px;
    }
}

</style>

</head>

<body>

<div class="container">

 Manual del Administrador
</a>

<br><br>

<a class="menu-btn"
   href="Manual De Admin.pdf"
   download>
   Descargar Manual PDF
</a>

<a class="manual"
   href="Manual De Admin.pdf"
   target="_blank">
   Ver Manual del Administrador
</a>

<ul>

<li>
<a class="menu-btn" href="implementaCliente.php">
Clientes
</a>
</li>

<li>
<a class="menu-btn" href="implementaRestaurante.php">
Restaurantes
</a>
</li>

<li>
<a class="menu-btn" href="implementaRepartidor.php">
Repartidores
</a>
</li>

<li>
<a class="menu-btn" href="implementaProducto.php">
Productos
</a>
</li>

<li>
<a class="menu-btn" href="implementaPedido.php">
Pedidos
</a>
</li>

<li>
<a class="menu-btn" href="implementaVenta.php">
Ventas
</a>
</li>

</ul>

<br>

<form method="POST">

    <button class="btn" name="backup">
        Generar Respaldo
    </button>

</form>

<br>

<form method="POST">

    <select name="frecuencia" class="select">

        <option value="diario">
            Respaldo Diario
        </option>

        <option value="semanal">
            Respaldo Semanal
        </option>

    </select>

    <br><br>

    <button class="btn" name="guardar_config">
        Guardar Configuración
    </button>

</form>

</div>

</body>
</html>