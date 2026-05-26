<?php
session_start();

$mysqli = new mysqli("localhost", "root", "murillo201", "pedidos_db");

$error = "";

if (isset($_POST['ingresar'])) {

    $nombre = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);

    $sql = "SELECT * FROM clientes 
            WHERE nombre='$nombre' 
            AND direccion='$direccion'";

    $res = $mysqli->query($sql);

    if ($res && $res->num_rows > 0) {

        $c = $res->fetch_assoc();

        $_SESSION['rol'] = 3;
        $_SESSION['id_cliente'] = $c['id_cliente'];
        $_SESSION['nombre'] = $c['nombre'];

        header("Location: seleccionar_restaurante.php");
        exit();

    } else {

        $error = "Nombre o dirección incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Login - Pedidos Ya</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

:root{
    --primary:#7c3aed;
    --secondary:#ec4899;
    --dark:#111827;
    --text:#6b7280;
    --white:#ffffff;
    --line:#e5e7eb;
    --shadow:0 10px 28px rgba(0,0,0,.08);
    --hover:0 18px 38px rgba(0,0,0,.12);
    --radius:22px;
    --transition:.3s ease;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Inter',sans-serif;

    background:
    radial-gradient(circle at top right, rgba(124,58,237,.06), transparent 25%),
    radial-gradient(circle at bottom left, rgba(236,72,153,.06), transparent 25%),
    linear-gradient(135deg,#f8fafc,#eef2ff,#ffffff);

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{

    background:var(--white);

    padding:32px;

    border-radius:var(--radius);

    box-shadow:var(--shadow);

    width:360px;

    text-align:center;
}

h2{

    font-size:32px;

    font-weight:800;

    margin-bottom:20px;

    background:linear-gradient(135deg,var(--primary),var(--secondary));

    -webkit-background-clip:text;

    -webkit-text-fill-color:transparent;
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

input[type="text"]{

    width:100%;

    padding:12px;

    margin:10px 0;

    border:1px solid var(--line);

    border-radius:12px;

    font-size:14px;

    outline:none;
}

input[type="text"]:focus{
    border-color:var(--primary);
}

button{

    width:100%;

    padding:12px;

    border:none;

    border-radius:14px;

    font-size:15px;

    font-weight:700;

    color:var(--white);

    background:linear-gradient(135deg,var(--primary),var(--secondary));

    cursor:pointer;

    transition:var(--transition);
}

button:hover{

    transform:translateY(-2px);

    box-shadow:var(--hover);
}

p{

    margin-top:15px;

    font-size:14px;

    color:var(--text);
}

a{

    color:var(--secondary);

    font-weight:600;

    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}

.error{

    color:red;

    margin-top:10px;
}

</style>

</head>

<body>

<div class="login-box">

    <h2>Login Cliente</h2>

    <a class="manual"
       href="Manual De Cliente.pdf"
       target="_blank">
       Ver Manual del Cliente
 </a>
 <br><br>

<a class="menu-btn"
   href="Manual De Cliente.pdf"
   download>
   Descargar Manual PDF
</a>

    <form method="POST">

        <input type="text"
               name="nombre"
               placeholder="Nombre"
               required>

        <input type="text"
               name="direccion"
               placeholder="Dirección"
               required>

        <button type="submit" name="ingresar">
            Ingresar
        </button>

        <?php
        if($error){
            echo "<p class='error'>$error</p>";
        }
        ?>

        <p>
            ¿Eres nuevo?
            <a href="registro_cliente.php">
                Regístrate aquí
            </a>
        </p>

    </form>

</div>

</body>
</html>