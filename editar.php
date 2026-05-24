<?php
include("conexion.php");

$id = $_GET['id'];

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $marca = $_POST['marca'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $sql = "UPDATE articulos SET
            nombre='$nombre',
            categoria='$categoria',
            marca='$marca',
            precio='$precio',
            stock='$stock'
            WHERE id=$id";

    $conn->query($sql);
    header("Location: dashboard.php");
}

$resultado = $conn->query("SELECT * FROM articulos WHERE id=$id");
$fila = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="login-box">
<h2>Editar Artículo</h2>

<form method="POST">
<input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>" required>
<input type="text" name="categoria" value="<?php echo $fila['categoria']; ?>" required>
<input type="text" name="marca" value="<?php echo $fila['marca']; ?>" required>
<input type="number" step="0.01" name="precio" value="<?php echo $fila['precio']; ?>" required>
<input type="number" name="stock" value="<?php echo $fila['stock']; ?>" required>
<button type="submit">Actualizar</button>
</form>

</div>

</body>
</html>
