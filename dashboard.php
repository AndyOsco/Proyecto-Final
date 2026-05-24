<?php
include("conexion.php");
$resultado = $conn->query("SELECT * FROM articulos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1>Gestión de Artículos</h1>
    <div>
        <a href="agregar.php" class="btn">Agregar</a>
        <a href="index.php" class="btn">Salir</a>
    </div>
</header>

<h2>Inventario</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Marca</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Acciones</th>
    </tr>

<?php while($fila = $resultado->fetch_assoc()) { ?>
<tr>
    <td><?php echo $fila['id']; ?></td>
    <td><?php echo $fila['nombre']; ?></td>
    <td><?php echo $fila['categoria']; ?></td>
    <td><?php echo $fila['marca']; ?></td>
    <td>$<?php echo $fila['precio']; ?></td>
    <td><?php echo $fila['stock']; ?></td>
    <td>
        <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn">Editar</a>
        <a href="eliminar.php?id=<?php echo $fila['id']; ?>" class="btn" onclick="return confirm('¿Eliminar este artículo?')">Eliminar</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
