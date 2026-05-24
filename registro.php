<?php
include("conexion.php");

$error = "";
$mensaje = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $verificar = $conn->query("SELECT * FROM usuarios WHERE correo='$correo'");

    if($verificar->num_rows > 0){
        $error = "Ese correo ya existe";
    } else {

        $sql = "INSERT INTO usuarios (correo, password)
                VALUES ('$correo','$password')";

        if($conn->query($sql)){
            $mensaje = "Usuario registrado correctamente";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="login-box">
    <h2>Registrarse</h2>

    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if($mensaje) echo "<p style='color:green;'>$mensaje</p>"; ?>

    <form method="POST">
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Registrarse</button>
    </form>

    <br>
    <a href="login.php">Volver al Login</a>
</div>

</body>
</html>
