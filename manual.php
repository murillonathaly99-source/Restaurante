<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Manual de Usuario</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:0;
}

.contenedor{
    width:90%;
    margin:auto;
    margin-top:20px;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.2);
}

h1{
    text-align:center;
}

iframe{
    width:100%;
    height:600px;
    border:none;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:blue;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

</style>
</head>

<body>

<div class="contenedor">

<?php

// CLIENTE
if(isset($_SESSION['id_cliente'])){

    $pdf = "Manual De Cliente.pdf";
    $titulo = "Manual de Cliente";
}

// REPARTIDOR
elseif(isset($_SESSION['id_repartidor'])){

    $pdf = "Manual De Repartidor.pdf";
    $titulo = "Manual de Repartidor";
}

// ADMIN
else{

    $pdf = "Manual De Admin.pdf";
    $titulo = "Manual de Administrador";
}

?>

<h1><?php echo $titulo; ?></h1>

<iframe src="<?php echo $pdf; ?>"></iframe>

<br>

<a class="btn"
   href="<?php echo $pdf; ?>"
   download>
   Descargar PDF
</a>

</div>

</body>
</html>