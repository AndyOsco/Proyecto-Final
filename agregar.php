<?php
include("conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $marca = $_POST['marca'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO articulos(nombre,categoria,marca,precio,stock)
            VALUES('$nombre','$categoria','$marca','$precio','$stock')";

    $conn->query($sql);
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="login-box">
<h2>Agregar Artículo</h2>

<form method="POST">
<input type="text" name="nombre" placeholder="Nombre" required>
<input type="text" name="categoria" placeholder="Categoría" required>
<input type="text" name="marca" placeholder="Marca" required>
<input type="number" step="0.01" name="precio" placeholder="Precio" required>
<input type="number" name="stock" placeholder="Stock" required>
<button type="submit">Guardar</button>
</form>

</div>

</body>
</html>
