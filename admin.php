<?php
$host = "localhost";
$user = "root";
$pass = "murillo201";
$db   = "pedidos_db";

$mysqli = new mysqli($host, $user, $pass, $db);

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

        $comando = "mysqldump --user=$user --password=$pass --host=$host $db > $archivo";
        system($comando);

        file_put_contents($ultimoArchivo, $ahora);
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrador</title>

<style>
body{
    font-family: Arial;
    text-align:center;
    padding:40px;
}

button{
    padding:10px;
    margin:10px;
}
</style>
</head>

<body>

<h2>Panel de Administración</h2>

<form method="POST">
    <button name="backup">Generar Respaldo</button>
</form>

<br>

<form method="POST">
    <select name="frecuencia">
        <option value="diario">Diario</option>
        <option value="semanal">Semanal</option>
    </select>
    <br>
    <button name="guardar_config">Guardar configuración</button>
</form>

</body>
</html>